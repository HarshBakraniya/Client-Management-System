<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    { 
        $query = Invoice::forUser(auth()->user())
            ->with(['client', 'project', 'items'])
            ->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $invoices = $query->get();

        $allForSummary = Invoice::forUser(auth()->user())->get();
        $gross = $allForSummary->sum('total');
        $collected = $allForSummary->sum(fn ($i) => (float) ($i->amount_paid ?? 0));

        $outstanding = Invoice::forUser(auth()->user())
            ->where('status', 'sent')
            ->get()
            ->sum(fn ($inv) => max(0, (float) $inv->total - (float) ($inv->amount_paid ?? 0)));

        return view('admin.invoices.index', compact(
            'invoices',
            'gross',
            'collected',
            'outstanding'
        ));
    }

    public function create(Request $request)
    {
        $targetProject = null;
        $targetClient = null;

        if ($request->filled('project')) {
            $targetProject = \App\Models\Project::forUser(auth()->user())->find($request->project);
            if ($targetProject) {
                $targetClient = $targetProject->client;
            }
        } elseif ($request->filled('client')) {
            $targetClient = auth()->user()->clients()->find($request->client);
        }

        $clients = $targetClient ? collect() : auth()->user()->clients()->where('status', 'active')->get();
        $projects = \App\Models\Project::forUser(auth()->user())->get();

        return view('admin.invoices.create', compact('clients', 'projects', 'targetClient', 'targetProject'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'project_id' => 'nullable|exists:projects,id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'status' => 'required|in:draft,sent,paid',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:255',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Ownership check: the chosen client must actually belong to this user
        $client = auth()->user()->clients()->findOrFail($validated['client_id']);

        // Calculate everything server-side — never trust totals sent from the browser
        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }
        $taxRate = $validated['tax_rate'] ?? 0;
        $taxAmount = round($subtotal * ($taxRate / 100), 2);
        $total = $subtotal + $taxAmount;

        $invoice = $client->invoices()->create([
            'project_id' => $validated['project_id'] ?? null,
            'invoice_number' => $this->generateInvoiceNumber(),
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'],
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'total' => $total,
            'amount_paid' => 0,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        foreach ($validated['items'] as $item) {
            $invoice->items()->create([
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        return redirect()->route('invoices.index')->with('success', 'Invoice created.');
    }

    public function edit(Invoice $invoice)
    {
        abort_unless($invoice->belongsToUser(auth()->user()), 403);

        $clients = auth()->user()->clients()->where('status', 'active')->get();
        $projects = \App\Models\Project::forUser(auth()->user())->get();
        $invoice->load('items');

        return view('admin.invoices.edit', compact('invoice', 'clients', 'projects'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->belongsToUser(auth()->user()), 403);

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'project_id' => 'nullable|exists:projects,id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'status' => 'required|in:draft,sent,paid',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:255',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        auth()->user()->clients()->findOrFail($validated['client_id']);

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }
        $taxRate = $validated['tax_rate'] ?? 0;
        $taxAmount = round($subtotal * ($taxRate / 100), 2);
        $total = $subtotal + $taxAmount;

        $invoice->update([
            'client_id' => $validated['client_id'],
            'project_id' => $validated['project_id'] ?? null,
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'],
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'total' => $total,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Simplest reliable approach: wipe old line items, recreate fresh ones
        $invoice->items()->delete();
        foreach ($validated['items'] as $item) {
            $invoice->items()->create([
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        return redirect()->route('invoices.index')->with('success', 'Invoice updated.');
    }

    public function destroy(Invoice $invoice)
    {
        abort_unless($invoice->belongsToUser(auth()->user()), 403);

        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Invoice deleted.');
    }

    private function generateInvoiceNumber(): string
    {
        $year = now()->year; $count = Invoice::forUser(auth()->user()) ->whereYear('created_at', $year) ->count() + 1; 
        
        $invoiceNumber = sprintf('INV-%d-%03d', $year, $count); 
        
        if (Invoice::where('invoice_number', $invoiceNumber)->exists()) 
        { 
            do { 
                $count++; 
                $invoiceNumber = sprintf('INV-%d-%03d', $year, $count); 
            } while (Invoice::where('invoice_number', $invoiceNumber)->exists()); 
        } 
            
        return $invoiceNumber;  
    }

    public function show(Invoice $invoice)
    {
        abort_unless($invoice->belongsToUser(auth()->user()), 403);

        $invoice->load([
            'client',
            'items',
            'project',
        ]);

        return view('admin.invoices.show', compact('invoice'));
    }
}
