@extends('layouts.admin')
@section('title', 'Payments')
@section('content')

<div class="space-y-6 animate-fade-in">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-[var(--border-color)]">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[var(--text-main)] tracking-tight">Payments Log</h1>
            <p class="text-xs sm:text-sm text-[var(--text-muted)] mt-1">
                Record and track payment receipts linked to issued client invoices.
            </p>
        </div>

        <a href="{{ route('payments.create', ['return_url' => url()->full()]) }}"
           class="px-4 py-2.5 text-xs font-black rounded-xl btn-primary flex items-center gap-2 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M5 12h14"/><path d="M12 5v14"/>
            </svg>
            Record Payment
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="clavio-card p-4">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Total Payments Recorded</p>
            <p class="text-2xl font-black text-[var(--text-main)] mt-1 font-mono">
                {{ $payments ? $payments->count() : 0 }}
            </p>
        </div>

        <div class="clavio-card p-4">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Total Settled Amount</p>
            <p class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1 font-mono">
                ${{ number_format($payments ? $payments->sum('amount') : 0, 2) }}
            </p>
        </div>

        <div class="clavio-card p-4">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Settlement Status</p>
            <p class="text-2xl font-black text-[var(--primary-text)] mt-1 font-mono">Recorded Only</p>
        </div>
    </div>

    {{-- Payments Table --}}
    <div class="clavio-card overflow-hidden">
        <div class="p-4 border-b border-[var(--border-color)] flex items-center justify-between gap-4 flex-wrap">
            <h3 class="text-sm font-extrabold text-[var(--text-main)]">Payment Records</h3>
            <div class="text-xs text-[var(--text-muted)] font-mono">
                Showing all payments
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[var(--border-color)] bg-[var(--bg-main)] text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider">
                        <th class="p-4">Payment Ref</th>
                        <th class="p-4">Linked Invoice</th>
                        <th class="p-4">Linked Client</th>
                        <th class="p-4">Amount</th>
                        <th class="p-4">Method</th>
                        <th class="p-4">Payment Date</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[var(--border-color)] text-xs font-medium">
                    @forelse($payments as $payment)
                        @php
                            $methodLabels = [
                                'cash'          => 'Cash',
                                'bank_transfer' => 'Bank Wire / ACH',
                                'cheque'        => 'Cheque',
                                'online'        => 'Online Credit Card',
                                'other'         => 'Other Method',
                            ];
                        @endphp

                        <tr class="hover:bg-[var(--bg-main)] transition-colors">
                            <td class="p-4 font-mono text-[10px] font-bold text-[var(--text-muted)]">
                                {{ $payment->reference_number ?? '—' }}
                            </td>

                            <td class="p-4 font-mono font-bold text-[var(--primary-text)]">
                                {{ $payment->invoice->invoice_number ?? '—' }}
                            </td>

                            <td class="p-4 font-bold text-[var(--text-main)]">
                                {{ $payment->client->name ?? '—' }}
                            </td>

                            <td class="p-4 font-mono font-bold text-emerald-600 dark:text-emerald-400">
                                ${{ number_format($payment->amount, 2) }}
                            </td>

                            <td class="p-4">
                                <span class="px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider rounded-lg border bg-[var(--primary-light)] text-[var(--primary-text)] border-[var(--primary-border)]">
                                    {{ $methodLabels[$payment->method] ?? $payment->method }}
                                </span>
                            </td>

                            <td class="p-4 text-[var(--text-muted)] font-mono">
                                {{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') : '—' }}
                            </td>

                            <td class="p-4">
                                <span class="px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider rounded-lg border bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/30">
                                    Recorded
                                </span>
                            </td>

                            <td class="p-4 text-right">
                                <form action="{{ route('payments.destroy', $payment) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return openDeleteModal(event, this, '{{ $payment->invoice->name }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-2.5 py-1 text-[11px] font-bold text-rose-500 hover:bg-rose-500/10 rounded-lg">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-[var(--text-muted)] font-semibold">
                                No payment records found. Click "Record Payment" to log a settlement.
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
                Delete Payment Record?
            </h2>

            <p class="text-sm text-[var(--text-muted)] mt-2">
                Are you sure you want to permanently delete
                <span id="delete-payment-name" class="font-bold text-[var(--text-main)]"></span>?
            </p>

            <p class="text-xs text-rose-500 font-bold mt-3">
                This will permanently delete the payment and all associated data,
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

        function openDeleteModal(event, form, paymentName) {
            event.preventDefault();

            deleteForm = form;

            document.getElementById('delete-payment-name').textContent = paymentName;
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
