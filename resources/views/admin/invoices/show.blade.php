@extends('layouts.admin')

@section('title', 'Invoice Statement')

@section('content')
<div class="fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop">

    <div id="printable-invoice"
     class="max-w-2xl w-full p-8 space-y-6 animate-scale-up
            bg-white text-slate-900 border border-slate-200 shadow-2xl
            max-h-[90vh] overflow-y-auto rounded-2xl">


        {{-- Invoice Header --}}
        <div class="flex items-start justify-between pb-6 border-b border-slate-200">

            <div>
                <h2 class="text-2xl font-black tracking-tight text-slate-950">
                    INVOICE STATEMENT
                </h2>

                <div class="flex items-center gap-2 mt-1">

                    <span class="text-xs font-mono text-cyan-700 font-bold">
                        {{ $invoice->invoice_number }}
                    </span>

                    <span class="text-[10px] font-mono text-slate-400">
                        (#{{ $invoice->id }})
                    </span>

                </div>
            </div>

            <div class="text-right">

                <span class="text-xl font-black text-cyan-600">
                    Clavio Platform
                </span>

                <p class="text-[10px] text-slate-500 mt-1">
                    Invoice Issue Date:
                    {{ \Carbon\Carbon::parse($invoice->issue_date)->format('Y-m-d') }}
                </p>

            </div>

        </div>


        {{-- Bill To Section --}}
        <div class="grid grid-cols-2 gap-4 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200">

            <div>

                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">
                    Billed To Client:
                </span>

                @php
                    $clientName = $invoice->client
                        ? ($invoice->client->company
                            ? $invoice->client->company . ' (' . $invoice->client->name . ')'
                            : $invoice->client->name)
                        : 'Unassigned Client';
                @endphp

                <p class="font-extrabold text-slate-900 text-sm">
                    {{ $clientName }}
                </p>

                <p class="text-slate-600 font-medium">
                    {{ $invoice->project?->title ?? 'General Engagement' }}
                </p>

                @if($invoice->client?->tax_id)

                    <p class="text-slate-500 font-mono text-[11px] mt-1.5">

                        <span class="font-bold text-slate-700">
                            Tax / VAT ID:
                        </span>

                        {{ $invoice->client->tax_id }}

                    </p>

                @endif

            </div>


            <div class="text-right">

                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">
                    Payment Status:
                </span>

                @php
                    $statusClass = match($invoice->status) {
                        'paid' => 'bg-emerald-100 text-emerald-800',
                        'sent' => 'bg-amber-100 text-amber-800',
                        default => 'bg-slate-100 text-slate-700',
                    };
                @endphp

                <span class="inline-block px-3 py-1 text-xs font-black uppercase rounded-md {{ $statusClass }}">
                    {{ $invoice->status }}
                </span>

                <p class="text-slate-500 mt-2 font-medium">
                    Due Date:
                    {{ \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') }}
                </p>

            </div>

        </div>


        {{-- Line Items --}}
        <div class="border border-slate-200 rounded-xl overflow-hidden">

            <table class="w-full text-left text-xs border-collapse">

                <thead>

                    <tr class="bg-slate-100 text-slate-600 font-bold uppercase text-[10px]">

                        <th class="p-3">
                            Deliverable Description
                        </th>

                        <th class="p-3 text-center">
                            Qty
                        </th>

                        <th class="p-3 text-right">
                            Unit Price
                        </th>

                        <th class="p-3 text-right">
                            Amount
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100 font-medium text-slate-800">

                    @forelse($invoice->items as $item)

                        <tr>

                            <td class="p-3 font-medium">
                                {{ $item->description }}
                            </td>

                            <td class="p-3 text-center font-mono">
                                {{ $item->quantity }}
                            </td>

                            <td class="p-3 text-right font-mono">
                                {{ number_format($item->unit_price, 2) }}
                            </td>

                            <td class="p-3 text-right font-mono font-bold">
                                {{ number_format($item->total, 2) }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4"
                                class="p-6 text-center text-slate-400">
                                No invoice items found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Totals --}}
        <div class="flex justify-end pt-2 text-xs">

            <div class="w-64 space-y-2 border-t border-slate-200 pt-3 font-mono">

                <div class="flex justify-between text-slate-600">

                    <span>
                        Subtotal:
                    </span>

                    <span>
                        {{ number_format($invoice->subtotal, 2) }}
                    </span>

                </div>

                <div class="flex justify-between text-slate-600">

                    <span>
                        Tax ({{ $invoice->tax_rate }}%):
                    </span>

                    <span>
                        {{ number_format($invoice->tax_amount, 2) }}
                    </span>

                </div>

                <div class="flex justify-between font-black text-slate-950 text-sm border-t border-slate-300 pt-2">

                    <span>
                        Total Amount:
                    </span>

                    <span class="text-cyan-700">
                        {{ number_format($invoice->total, 2) }}
                    </span>

                </div>

            </div>

        </div>


        {{-- Notes --}}
        @if($invoice->notes)

            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600">

                <span class="font-bold block text-slate-800 mb-0.5">
                    Notes & Terms:
                </span>

                {{ $invoice->notes }}

            </div>

        @endif


        {{-- Modal Footer --}}
        <div class="pt-4 border-t border-slate-200 flex items-center justify-between no-print gap-2 flex-wrap">

            <div class="flex items-center gap-2">

                <button
                    onclick="window.print()"
                    class="px-4 py-2 text-xs font-bold rounded-xl bg-slate-900 text-white hover:bg-slate-800 flex items-center gap-1.5 shadow-sm">

                    <span>🖨️</span>
                    Print / Save PDF

                </button>

            </div>


            <a href="{{ url()->previous() }}"
               class="px-4 py-2 text-xs font-bold rounded-xl bg-slate-200 text-slate-800 hover:bg-slate-300">

                Close Statement

            </a>

        </div>

    </div>

</div>


{{-- Print CSS --}}
<style>
    @media print {

        body {
            background: white !important;
        }

        body * {
            visibility: hidden;
        }

        #printable-invoice,
        #printable-invoice * {
            visibility: visible;
        }

        #printable-invoice {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none !important;
            border: none !important;
            border-radius: 0 !important;
        }

        #printable-invoice > div:last-child {
            display: none !important;
        }

        @page {
            margin: 15mm;
        }
    }
</style>

@endsection