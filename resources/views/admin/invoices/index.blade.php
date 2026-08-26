@extends('layouts.admin')

@section('title', 'Invoices')

@section('content')

<div class="space-y-6 animate-fade-in">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-[var(--border-color)]">

        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[var(--text-main)] tracking-tight">
                Invoices Ledger
            </h1>

            <p class="text-xs sm:text-sm text-[var(--text-muted)] mt-1">
                Itemized billing statements, tax calculations, and payment tracking.
            </p>
        </div>

        <a href="{{ route('invoices.create', ['return_url' => url()->full()]) }}"
           class="px-4 py-2.5 text-xs font-black rounded-xl btn-primary flex items-center gap-2 shadow-md">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-4 h-4"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2.5">

                <path d="M5 12h14"/>
                <path d="M12 5v14"/>

            </svg>

            Create Invoice

        </a>

    </div>


    {{-- =========================================================
         SUMMARY CARDS
    ========================================================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        {{-- Gross --}}
        <div class="clavio-card p-4">

            <p class="text-[10px] font-extrabold uppercase tracking-wider text-[var(--text-muted)]">
                Gross Invoiced Volume
            </p>

            <p class="text-2xl font-black text-[var(--text-main)] mt-1 font-mono">
                ${{ number_format($gross, 2) }}
            </p>

        </div>


        {{-- Collected --}}
        <div class="clavio-card p-4">

            <p class="text-[10px] font-extrabold uppercase tracking-wider text-[var(--text-muted)]">
                Revenue Collected
            </p>

            <p class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1 font-mono">
                ${{ number_format($collected, 2) }}
            </p>

        </div>


        {{-- Outstanding --}}
        <div class="clavio-card p-4">

            <p class="text-[10px] font-extrabold uppercase tracking-wider text-[var(--text-muted)]">
                Outstanding Balance
            </p>

            <p class="text-2xl font-black text-amber-600 dark:text-amber-400 mt-1 font-mono">
                ${{ number_format($outstanding, 2) }}
            </p>

        </div>

    </div>


    {{-- =========================================================
         STATUS FILTER
    ========================================================== --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-1">

        <span class="text-xs font-bold text-[var(--text-muted)] uppercase tracking-wider mr-1 whitespace-nowrap">
            Filter Status:
        </span>


        {{-- ALL --}}
        <a href="{{ route('invoices.index') }}"
           class="invoice-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] transition-all whitespace-nowrap
           {{ !request('status') || request('status') === 'all'
                ? 'btn-primary'
                : 'bg-[var(--bg-card)] text-[var(--text-muted)] hover:border-[var(--border-hover)]' }}">

            All

        </a>


        {{-- DRAFT --}}
        <a href="{{ route('invoices.index', ['status' => 'draft']) }}"
           class="invoice-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] transition-all whitespace-nowrap
           {{ request('status') === 'draft'
                ? 'btn-primary'
                : 'bg-[var(--bg-card)] text-[var(--text-muted)] hover:border-[var(--border-hover)]' }}">

            Draft

        </a>


        {{-- SENT --}}
        <a href="{{ route('invoices.index', ['status' => 'sent']) }}"
           class="invoice-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] transition-all whitespace-nowrap
           {{ request('status') === 'sent'
                ? 'btn-primary'
                : 'bg-[var(--bg-card)] text-[var(--text-muted)] hover:border-[var(--border-hover)]' }}">

            Sent

        </a>


        {{-- PAID --}}
        <a href="{{ route('invoices.index', ['status' => 'paid']) }}"
           class="invoice-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] transition-all whitespace-nowrap
           {{ request('status') === 'paid'
                ? 'btn-primary'
                : 'bg-[var(--bg-card)] text-[var(--text-muted)] hover:border-[var(--border-hover)]' }}">

            Paid

        </a>

    </div>


    {{-- =========================================================
         INVOICE TABLE
    ========================================================== --}}
    <div class="clavio-card overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left border-collapse">

                {{-- TABLE HEADER --}}
                <thead>

                    <tr class="border-b border-[var(--border-color)] bg-[var(--bg-main)] text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider">

                        <th class="p-4">
                            Invoice #
                        </th>

                        <th class="p-4">
                            Client
                        </th>

                        <th class="p-4">
                            Project / Engagement
                        </th>

                        <th class="p-4 text-center">
                            Items
                        </th>

                        <th class="p-4">
                            Total Amount
                        </th>

                        <th class="p-4">
                            Status
                        </th>

                        <th class="p-4">
                            Due Date
                        </th>

                        <th class="p-4 text-right">
                            Actions
                        </th>

                    </tr>

                </thead>


                {{-- TABLE BODY --}}
                <tbody class="divide-y divide-[var(--border-color)] text-xs font-medium">


                    {{-- =================================================
                         INVOICE LOOP
                    ================================================== --}}
                    @forelse($invoices as $invoice)


                        @php

                            /*
                             * Status badge
                             */
                            $badgeClass = 'bg-slate-500/10 text-slate-500 border-slate-500/20';

                            if ($invoice->status === 'paid') {
                                $badgeClass = 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/30';
                            }

                            if ($invoice->status === 'sent') {
                                $badgeClass = 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/30';
                            }


                            /*
                             * Client name
                             *
                             * Company + contact name
                             */
                            $clientName = $invoice->client
                                ? ($invoice->client->company
                                    ? $invoice->client->company . ' (' . $invoice->client->name . ')'
                                    : $invoice->client->name)
                                : 'Unassigned Client';


                            /*
                             * Project name
                             */
                            $projectName = $invoice->project
                                ? $invoice->project->title
                                : 'Standard Engagement';


                            /*
                             * Number of line items
                             */
                            $itemsCount = $invoice->items->count();

                        @endphp


                        <tr class="hover:bg-[var(--bg-main)] transition-colors">


                            {{-- =========================================
                                 INVOICE NUMBER
                            ========================================== --}}
                            <td class="p-4">

                                <span class="font-mono font-bold text-[var(--primary-text)]">
                                    {{ $invoice->invoice_number }}
                                </span>

                            </td>


                            {{-- =========================================
                                 CLIENT
                            ========================================== --}}
                            <td class="p-4">

                                <div class="font-bold text-[var(--text-main)]">
                                    {{ $clientName }}
                                </div>

                            </td>


                            {{-- =========================================
                                 PROJECT
                            ========================================== --}}
                            <td class="p-4 text-[var(--text-muted)]">

                                {{ $projectName }}

                            </td>


                            {{-- =========================================
                                 ITEMS COUNT
                            ========================================== --}}
                            <td class="p-4 text-center font-mono text-[var(--text-muted)]">

                                {{ $itemsCount }}

                            </td>


                            {{-- =========================================
                                 TOTAL
                            ========================================== --}}
                            <td class="p-4">

                                <span class="font-mono font-bold text-[var(--text-main)]">
                                    ${{ number_format($invoice->total, 2) }}
                                </span>

                            </td>


                            {{-- =========================================
                                 STATUS
                            ========================================== --}}
                            <td class="p-4">

                                <span class="px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider rounded-lg border {{ $badgeClass }}">

                                    {{ $invoice->status }}

                                </span>

                            </td>


                            {{-- =========================================
                                 DUE DATE
                            ========================================== --}}
                            <td class="p-4 text-[var(--text-muted)] font-mono whitespace-nowrap">

                                {{ \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') }}

                            </td>


                            {{-- =========================================
                                 ACTIONS
                            ========================================== --}}
                            <td class="p-4 text-right whitespace-nowrap">


                                {{-- VIEW --}}
                                <a href="{{ route('invoices.show', $invoice) }}"
                                   class="inline-block px-2.5 py-1 text-[11px] font-bold rounded-lg border border-[var(--border-color)] text-[var(--primary-text)] hover:bg-[var(--primary-light)] transition-colors">

                                    View Statement

                                </a>


                                {{-- EDIT --}}
                                <a href="{{ route('invoices.edit', [
                                    'invoice' => $invoice,
                                    'return_url' => url()->full()
                                ]) }}"
                                   class="inline-block px-2.5 py-1 text-[11px] font-bold rounded-lg border border-[var(--border-color)] text-[var(--primary-text)] hover:bg-[var(--primary-light)] transition-colors">

                                    Edit

                                </a>


                                {{-- MARK PAID --}}
                                @if($invoice->status !== 'paid')

                                    <form action="{{ route('invoices.mark-paid', $invoice) }}"
                                          method="POST"
                                          class="inline">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="px-2.5 py-1 text-[11px] font-bold rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/20 transition-colors">

                                            Mark Paid

                                        </button>

                                    </form>

                                @endif


                                {{-- DELETE --}}
                                <form action="{{ route('invoices.destroy', $invoice) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return openDeleteModal(event, this, '{{ $invoice->name }}')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="px-2 py-1 text-[11px] font-bold text-rose-500 hover:bg-rose-500/10 rounded-lg transition-colors">

                                        Delete

                                    </button>

                                </form>


                            </td>

                        </tr>


                    {{-- =================================================
                         EMPTY STATE
                    ================================================== --}}
                    @empty

                        <tr>

                            <td colspan="8"
                                class="p-10 text-center">

                                <div class="flex flex-col items-center justify-center">

                                    <div class="w-12 h-12 rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] flex items-center justify-center mb-3">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="w-6 h-6 text-[var(--text-muted)]"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="1.8">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M9 14.25l6-6m4.5-3.493V21.75H4.5V4.757A2.25 2.25 0 016.75 2.5h10.5A2.25 2.25 0 0119.5 4.757z"/>

                                        </svg>

                                    </div>

                                    <p class="text-sm font-bold text-[var(--text-main)]">
                                        No invoices found
                                    </p>

                                    <p class="text-xs text-[var(--text-muted)] mt-1">
                                        There are no invoices matching the current filter.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse


                </tbody>

            </table>

        </div>

    </div>

</div>

 <div id="delete-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center p-4"
     style="background: rgba(0,0,0,0.6);">

        <div class="w-full max-w-md rounded-2xl p-6 bg-[var(--bg-card)] border border-[var(--border-color)] shadow-2xl">

            <h2 class="text-lg font-black text-[var(--text-main)]">
                Delete Invoice?
            </h2>

            <p class="text-sm text-[var(--text-muted)] mt-2">
                Are you sure you want to permanently delete
                <span id="delete-invoice-name" class="font-bold text-[var(--text-main)]"></span>?
            </p>

            <p class="text-xs text-rose-500 font-bold mt-3">
                This will permanently delete the invoice and all associated data,
                including files, and other records.
            </p>

            <p class="text-xs text-[var(--text-muted)] mt-2">
                This action cannot be undone.
            </p>

            <div class="flex justify-end gap-2 mt-5">

                <button type="button"
                        onclick="closeDeleteModal()"
                        class="px-4 py-2 text-xs font-bold rounded-xl border border-[var(--border-color)] text-[var(--text-muted)]">
                    Cancel
                </button>

                <button type="button"
                        onclick="confirmDelete()"
                        class="px-4 py-2 text-xs font-black rounded-xl bg-rose-600 text-white hover:bg-rose-700 transition-colors">
                    Delete Permanently
                </button>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>

        let deleteForm = null;

        function openDeleteModal(event, form, invoiceName) {
            event.preventDefault();

            deleteForm = form;

            document.getElementById('delete-invoice-name').textContent = invoiceName;
            document.getElementById('delete-modal').classList.remove('hidden');

            return false;
        }

        function closeDeleteModal() {
            deleteForm = null;

            document.getElementById('delete-modal').classList.add('hidden');
        }

        function confirmDelete() {
            if (deleteForm) {
                deleteForm.submit();
            }
        }
</script>

@endpush
