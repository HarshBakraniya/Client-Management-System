<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::forUser(auth()->user())->with(['invoice', 'client'])->latest();

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        $payments = $query->get();

        return view('admin.payments.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $invoices = Invoice::forUser(auth()->user())->with('client')->whereIn('status', ['sent', 'draft'])->get();
        $selectedInvoiceId = $request->query('invoice_id');

        return view('admin.payments.create', compact('invoices', 'selectedInvoiceId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|in:cash,bank_transfer,cheque,online,other',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $invoice = Invoice::forUser(auth()->user())->findOrFail($validated['invoice_id']);

        $invoice->payments()->create([
            'client_id' => $invoice->client_id,
            'amount' => $validated['amount'],
            'method' => $validated['method'],
            'reference_number' => $this->generateRandomPaymentReference(),
            'payment_date' => $validated['payment_date'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'approved',
            'recorded_by' => 'admin',
        ]);

        $this->recalculateInvoice($invoice);

        return redirect()->route('payments.index')->with('success', 'Payment recorded.');
    }

    public function edit(Payment $payment)
    {
        abort_unless($payment->belongsToUser(auth()->user()), 403);

        return view('admin.payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        abort_unless($payment->belongsToUser(auth()->user()), 403);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|in:cash,bank_transfer,cheque,online,other',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $payment->update($validated);

        $this->recalculateInvoice($payment->invoice);

        return redirect()->route('payments.index')->with('success', 'Payment updated.');
    }

    public function destroy(Payment $payment)
    {
        abort_unless($payment->belongsToUser(auth()->user()), 403);

        $invoice = $payment->invoice;
        $payment->delete();

        $this->recalculateInvoice($invoice);

        return redirect()->route('payments.index')->with('success', 'Payment deleted.');
    }

    private function recalculateInvoice(Invoice $invoice): void
    {
        $totalPaid = $invoice->payments()->sum('amount');
        $invoice->amount_paid = $totalPaid;

        if ($invoice->total > 0 && $totalPaid >= $invoice->total) {
            $invoice->status = 'paid';
        } elseif ($invoice->status === 'paid' && $totalPaid < $invoice->total) {
            $invoice->status = 'sent'; // reverts if a payment was deleted/reduced below full amount
        }

        $invoice->save();
    }

    private function generateRandomPaymentReference(): string
    {
        $year = now()->year;
        
        // Generates a shorter format like: PAY-2026-A4F9
        return sprintf('PAY-%d-%s', $year, strtoupper(Str::random(4)));
    }
}
