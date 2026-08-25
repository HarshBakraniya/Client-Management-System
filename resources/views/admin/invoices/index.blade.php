@extends('layouts.admin')
@section('title', 'Invoices')
@section('content')
<div class="space-y-6 animate-fade-in">
  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-[var(--border-color)]">
    <div>
      <h1 class="text-2xl sm:text-3xl font-black text-[var(--text-main)] tracking-tight">Invoices Ledger</h1>
      <p class="text-xs sm:text-sm text-[var(--text-muted)] mt-1">Itemized billing statements, tax calculations, and payment tracking.</p>
    </div>
    <button id="add-invoice-btn" class="px-4 py-2.5 text-xs font-black rounded-xl btn-primary flex items-center gap-2 shadow-md">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
      Create Invoice
    </button>
  </div>

  <!-- Overview Summary Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="clavio-card p-4">
      <p class="text-[10px] font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Gross Invoiced Volume</p>
      <p id="inv-summary-gross" class="text-2xl font-black text-[var(--text-main)] mt-1 font-mono">$0.00</p>
    </div>
    <div class="clavio-card p-4">
      <p class="text-[10px] font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Revenue Collected</p>
      <p id="inv-summary-collected" class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1 font-mono">$0.00</p>
    </div>
    <div class="clavio-card p-4">
      <p class="text-[10px] font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Outstanding Balance</p>
      <p id="inv-summary-outstanding" class="text-2xl font-black text-amber-600 dark:text-amber-400 mt-1 font-mono">$0.00</p>
    </div>
  </div>

  <!-- Filters -->
  <div class="flex items-center gap-2 overflow-x-auto pb-1">
    <span class="text-xs font-bold text-[var(--text-muted)] uppercase tracking-wider mr-1">Filter Status:</span>
    <button data-status="all" class="invoice-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all">All</button>
    <button data-status="draft" class="invoice-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all">Draft</button>
    <button data-status="sent" class="invoice-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all">Sent</button>
    <button data-status="paid" class="invoice-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all">Paid</button>
  </div>

  <!-- Invoices Table -->
  <div class="clavio-card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-[var(--border-color)] bg-[var(--bg-main)] text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider">
            <th class="p-4">Invoice #</th>
            <th class="p-4">Client</th>
            <th class="p-4">Project / Engagement</th>
            <th class="p-4 text-center">Items</th>
            <th class="p-4">Total Amount</th>
            <th class="p-4">Status</th>
            <th class="p-4">Due Date</th>
            <th class="p-4 text-right">Actions</th>
          </tr>
        </thead>
        <tbody id="invoices-tbody" class="divide-y divide-[var(--border-color)] text-xs font-medium">
          <!-- Rendered via JS -->
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection