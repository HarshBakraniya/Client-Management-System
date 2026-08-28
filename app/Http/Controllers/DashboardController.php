<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // KPI 1: Active clients
        $activeClients = Client::where('user_id', $userId)
            ->where('status', 'active')
            ->count();

        // KPI 2: Invoices this month
        $invoicesThisMonth = Invoice::forUser(auth()->user())
            ->whereMonth('issue_date', now()->month)
            ->whereYear('issue_date', now()->year)
            ->count();

        // KPI 3: Payments collected (all time or this month – choose one)
        $paymentsCollected = Payment::forUser(auth()->user())->sum('amount');

        // KPI 4: Outstanding balance
        $outstanding = Invoice::forUser(auth()->user())
            ->where('status', 'sent')
            ->get()
            ->sum(fn ($inv) => max(0, (float) $inv->total - (float) ($inv->amount_paid ?? 0)));

        // Chart 1: Revenue last 6 months
        $revenueLabels = [];
        $revenueData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $revenueLabels[] = $month->format('M Y');

            $sum = Payment::forUser(auth()->user())
                ->whereMonth('payment_date', $month->month)
                ->whereYear('payment_date', $month->year)
                ->sum('amount');

            $revenueData[] = (float) $sum;
        }

        // Chart 2: Invoice status breakdown
        $statusCounts = Invoice::forUser(auth()->user())
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusLabels = ['draft', 'sent', 'paid'];
        $statusData = [
            $statusCounts['draft'] ?? 0,
            $statusCounts['sent'] ?? 0,
            $statusCounts['paid'] ?? 0,
        ];

        // Recent invoices
        $recentInvoices = Invoice::forUser(auth()->user())
            ->with('client')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'activeClients',
            'invoicesThisMonth',
            'paymentsCollected',
            'outstanding',
            'revenueLabels',
            'revenueData',
            'statusLabels',
            'statusData',
            'recentInvoices'
        ));
    }
}