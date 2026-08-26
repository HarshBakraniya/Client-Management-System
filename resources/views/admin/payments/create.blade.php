@extends('layouts.admin')
@section('title', 'Add Payment')
@section('content')

<div class="fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop">

    <div class="clavio-card max-w-lg w-full p-6 space-y-5 animate-scale-up">
        <div class="flex items-center justify-between pb-3 border-b border-[var(--border-color)]">
            <h3 class="text-lg font-black text-[var(--text-main)]">
                Record Payment Receipt
            </h3>
            <a href="{{ request('return_url', route('payments.index')) }}" class="text-[var(--text-muted)] hover:text-[var(--text-main)] text-xl font-bold">
                &times;
            </a>
        </div>

        <form id="add-payment-form"
              action="{{ route('payments.store') }}"
              method="POST"
              class="space-y-4">

            @csrf

            {{-- Select Invoice --}}
            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">
                    Select Invoice *
                </label>
                <select id="p-invoice" name="invoice_id" required class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">

                    @foreach($invoices as $invoice)
                        @php
                            $invoiceTotal = (float) ($invoice->total ?? 0);
                            $amountPaid = (float) ($invoice->amount_paid ?? 0);
                            $balance = max(0, $invoiceTotal - $amountPaid);
                        @endphp

                        <option value="{{ $invoice->id }}"
                                data-total="{{ $invoiceTotal }}"
                                data-paid="{{ $amountPaid }}"
                                data-balance="{{ $balance }}"
                                {{ (string) $selectedInvoiceId === (string) $invoice->id ? 'selected' : '' }}>

                            {{ $invoice->invoice_number }}
                            —
                            {{ $invoice->client->company ?? $invoice->client->name ?? 'Unknown Client' }}
                            (Balance: {{ number_format($balance, 2) }})
                        </option>
                    @endforeach
                </select>

                @error('invoice_id')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>


            {{-- Amount + Method --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">
                        Payment Amount ($) *
                    </label>

                    <input type="number"
                        id="p-amount"
                        name="amount"
                        value="{{ old('amount') }}"
                        min="0.01"
                        step="0.01"
                        required
                        readonly
                        placeholder="0.00"
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono font-bold">

                    <p id="p-balance" class="text-[10px] text-[var(--text-muted)] mt-1">
                        Remaining Balance: $0.00
                    </p>

                    @error('amount')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">
                        Payment Method *
                    </label>

                    <select id="p-method" name="method" required class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">

                        <option value="bank_transfer"
                            {{ old('method', 'bank_transfer') === 'bank_transfer' ? 'selected' : '' }}>
                            Bank Wire / ACH
                        </option>

                        <option value="online"
                            {{ old('method') === 'online' ? 'selected' : '' }}>
                            Online Credit Card
                        </option>

                        <option value="cash"
                            {{ old('method') === 'cash' ? 'selected' : '' }}>
                            Cash
                        </option>

                        <option value="cheque"
                            {{ old('method') === 'cheque' ? 'selected' : '' }}>
                            Cheque
                        </option>

                        <option value="other"
                            {{ old('method') === 'other' ? 'selected' : '' }}>
                            Other Method
                        </option>

                    </select>

                    @error('method')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror

                </div>
            </div>

            {{-- Payment Date --}}
            <div>

                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">
                    Payment Date *
                </label>

                <input type="date"
                       id="p-date"
                       name="payment_date"
                       value="{{ old('payment_date', now()->format('Y-m-d')) }}"
                       required
                       class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono">

                @error('payment_date')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror

            </div>

            {{-- Notes --}}
            <div>

                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">
                    Payment Notes / Reference
                </label>

                <input type="text"
                       id="p-notes"
                       name="notes"
                       value="{{ old('notes') }}"
                       placeholder="e.g. Wire reference #ACH-99210"
                       class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input">

                @error('notes')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror

            </div>


            {{-- Footer --}}
            <div class="pt-3 border-t border-[var(--border-color)] flex items-center justify-end gap-3">

                <a href="{{ request('return_url', route('payments.index')) }}" class="px-4 py-2 text-xs font-bold rounded-xl btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="px-5 py-2 text-xs font-black rounded-xl btn-primary">
                    Record Settlement
                </button>

            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const invSelect = document.getElementById('p-invoice');
        const amountInput = document.getElementById('p-amount');
        const balanceText = document.getElementById('p-balance');

        if (!invSelect || !amountInput) {
            return;
        }

        function updatePaymentAmount() {

            const selectedOption =
                invSelect.options[invSelect.selectedIndex];

            if (!selectedOption) {
                amountInput.value = '';
                balanceText.textContent = 'Remaining Balance: $0.00';
                return;
            }

            const total = parseFloat(
                selectedOption.dataset.total || '0'
            );

            const paid = parseFloat(
                selectedOption.dataset.paid || '0'
            );

            const balance = Math.max(0, total - paid);

            console.log('Invoice Total:', total);
            console.log('Amount Paid:', paid);
            console.log('Remaining Balance:', balance);

            amountInput.value = balance.toFixed(2);

            balanceText.textContent =
                `Remaining Balance: $${balance.toFixed(2)}`;
        }

        updatePaymentAmount();

        invSelect.addEventListener('change', updatePaymentAmount);

    });
</script>
@endpush