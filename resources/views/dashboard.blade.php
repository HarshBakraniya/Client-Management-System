@extends('layouts.admin')
@section('title','Dashboard')
@section('content')

    <div class="space-y-8 animate-fade-in">
      <!-- Header Banner -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[var(--border-color)]">
        <div>
          <h1 class="text-2xl sm:text-3xl font-black text-[var(--text-main)] tracking-tight">Clavio Dashboard</h1>
          <p class="text-xs sm:text-sm text-[var(--text-muted)] mt-1">Overview of client relationships, invoice states, and recorded payments.</p>
        </div>
        <div class="flex items-center gap-2">
          <a href="{{ route('clients.create', ['return_url' => url()->full()]) }}" id="quick-client-btn" class="px-3.5 py-2 text-xs font-bold rounded-xl btn-secondary flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[var(--primary-text)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Add Client
          </a>
          <button id="quick-invoice-btn" class="px-4 py-2 text-xs font-black rounded-xl btn-primary flex items-center gap-1.5 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            Create Invoice
          </button>
        </div>
      </div>

      <!-- KPI Cards Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- KPI 1: Active Clients -->
        <div class="clavio-card p-5 relative overflow-hidden group">
          <div class="flex items-center justify-between">
            <span class="text-xs font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Active Clients</span>
            <div class="p-2 rounded-xl bg-[var(--primary-light)] text-[var(--primary-text)]">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
          </div>
          <div class="mt-3">
            <span id="kpi-active-clients" class="text-3xl font-black text-[var(--text-main)] font-mono">{{ $activeClients ?? 0 }}</span>
            <span class="text-xs text-[var(--text-muted)] ml-2">clients</span>
          </div>
          <p class="text-[11px] text-[var(--text-muted)] mt-2">Active business accounts</p>
        </div>

        <!-- KPI 2: Invoices This Month -->
        <div class="clavio-card p-5 relative overflow-hidden group">
          <div class="flex items-center justify-between">
            <span class="text-xs font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Invoices This Month</span>
            <div class="p-2 rounded-xl bg-teal-500/10 text-teal-600 dark:text-teal-400">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
          </div>
          <div class="mt-3">
            <span id="kpi-invoices-month" class="text-3xl font-black text-[var(--text-main)] font-mono">{{ $invoicesThisMonth ?? 0 }}</span>
            <span class="text-xs text-[var(--text-muted)] ml-2">statements</span>
          </div>
          <p id="kpi-month-label" class="text-[11px] text-[var(--text-muted)] mt-2">Issued this month</p>
        </div>

        <!-- KPI 3: Payments Collected -->
        <div class="clavio-card p-5 relative overflow-hidden group">
          <div class="flex items-center justify-between">
            <span class="text-xs font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Payments Collected</span>
            <div class="p-2 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
            </div>
          </div>
          <div class="mt-3">
            <span id="kpi-revenue-collected" class="text-3xl font-black text-emerald-600 dark:text-emerald-400 font-mono">${{ number_format($paymentsCollected ?? 0, 2) }}</span>
          </div>
          <p class="text-[11px] text-[var(--text-muted)] mt-2">Recorded payment settlements</p>
        </div>

        <!-- KPI 4: Outstanding Balance -->
        <div class="clavio-card p-5 relative overflow-hidden group">
          <div class="flex items-center justify-between">
            <span class="text-xs font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Outstanding Balance</span>
            <div class="p-2 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
          </div>
          <div class="mt-3">
            <span id="kpi-outstanding-balance" class="text-3xl font-black text-amber-600 dark:text-amber-400 font-mono">${{ number_format($outstanding ?? 0, 2) }}</span>
          </div>
          <p class="text-[11px] text-[var(--text-muted)] mt-2">Unpaid & pending invoices</p>
        </div>
      </div>

      <!-- Dashboard Charts Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Monthly Chart (2 cols on lg) -->
        <div class="lg:col-span-2 clavio-card p-6 space-y-4">
          <div class="flex items-center justify-between pb-2 border-b border-[var(--border-color)]">
            <div>
              <h3 class="text-base font-extrabold text-[var(--text-main)]">Revenue Collections</h3>
              <p class="text-xs text-[var(--text-muted)] mt-0.5">Monthly revenue collected over the last 6 months</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-[var(--primary-light)] text-[var(--primary-text)] font-mono text-[10px] font-bold">LAST 6 MONTHS</span>
          </div>
          <div class="relative h-64 w-full">
            <canvas id="revenue-chart"></canvas>
          </div>
        </div>

        <!-- Invoice Status Breakdown Chart (1 col on lg) -->
        <div class="clavio-card p-6 space-y-4">
          <div class="flex items-center justify-between pb-2 border-b border-[var(--border-color)]">
            <div>
              <h3 class="text-base font-extrabold text-[var(--text-main)]">Invoice Status Breakdown</h3>
              <p class="text-xs text-[var(--text-muted)] mt-0.5">Count of invoices by status</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-teal-500/10 text-teal-600 dark:text-teal-400 font-mono text-[10px] font-bold">DISTRIBUTION</span>
          </div>
          <div class="relative h-64 w-full flex items-center justify-center">
            <canvas id="status-chart"></canvas>
          </div>
        </div>
      </div>

      <!-- Recent Invoices Summary Table -->
      <div class="clavio-card p-6 space-y-4">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-base font-extrabold text-[var(--text-main)]">Recent Invoices</h3>
            <p class="text-xs text-[var(--text-muted)] mt-0.5">Quick access to latest billing activity.</p>
          </div>
          <a href="{{ route('invoices.index') }}" id="view-all-invoices-btn" class="px-3 py-1.5 text-xs font-bold rounded-lg border border-[var(--border-color)] text-[var(--primary-text)] hover:bg-[var(--primary-light)] transition-all">
            View All Invoices →
          </a>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-[var(--border-color)] bg-[var(--bg-main)] text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider">
                <th class="p-3">Invoice #</th>
                <th class="p-3">Client</th>
                <th class="p-3">Issue Date</th>
                <th class="p-3">Amount</th>
                <th class="p-3">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[var(--border-color)] text-xs">
                @forelse($recentInvoices as $inv)
                    <tr>
                        <td class="p-3 font-mono font-bold text-[var(--primary-text)]">{{ $inv->invoice_number }}</td>
                        <td class="p-3 font-bold">{{ $inv->client->name ?? '—' }}</td>
                        <td class="p-3 font-mono text-[var(--text-muted)]">
                            {{ $inv->issue_date ? \Carbon\Carbon::parse($inv->issue_date)->format('Y-m-d') : '—' }}
                        </td>
                        <td class="p-3 font-mono">${{ number_format($inv->total, 2) }}</td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-lg border
                                {{ $inv->status === 'paid' ? 'bg-emerald-500/10 text-emerald-500 border-emerald-500/30' :
                                  ($inv->status === 'sent' ? 'bg-amber-500/10 text-amber-500 border-amber-500/30' :
                                  'bg-slate-500/10 text-slate-500 border-slate-500/30') }}">
                                {{ $inv->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-[var(--text-muted)]">No invoices yet.</td>
                    </tr>
                @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.dashboardChartData = {
            // Best: use server-prepared data
            revenueLabels: @json($revenueLabels ?? []),
            revenueData: @json($revenueData ?? []),
            statusLabels: @json($statusLabels ?? ['Draft', 'Sent', 'Paid']),
            statusData: @json($statusData ?? [0, 0, 0]),

            // Optional fallback arrays
            invoices: @json($chartInvoices ?? []),
            payments: @json($chartPayments ?? []),
        };
    </script>

    @vite('resources/js/dashboard.js')
@endpush