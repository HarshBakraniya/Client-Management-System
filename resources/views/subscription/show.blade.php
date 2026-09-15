@extends('layouts.admin')
@section('title', 'Upgrade Plan')
@section('content')

<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-black text-[var(--text-main)]">Upgrade Your Plan</h1>
        <p class="text-sm text-[var(--text-muted)] mt-1">Current plan: <span class="font-bold text-[var(--primary-text)]">{{ ucfirst(auth()->user()->plan) }}</span></p>
    </div>

    @if(session('success'))
        <div class="clavio-card p-4 rounded-xl text-sm text-emerald-600 border border-emerald-500/30 bg-emerald-500/10">
            {{ session('success') }}
        </div>
    @endif

    @if($pendingRequest)
        <div class="clavio-card p-6 text-center">
            <p class="text-sm font-bold text-[var(--text-main)]">You have a pending request for the {{ ucfirst($pendingRequest->requested_plan) }} plan.</p>
            <p class="text-xs text-[var(--text-muted)] mt-1">Reference: {{ $pendingRequest->payment_reference }} — awaiting approval.</p>
        </div>
    @else
        <div class="clavio-card p-6 space-y-5">
            <div class="p-4 rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] text-xs text-[var(--text-muted)]">
                <p class="font-bold text-[var(--text-main)] mb-1">Payment Instructions</p>
                <p>Transfer the plan amount to: <span class="font-mono font-bold text-[var(--text-main)]">Bank: Example Bank, A/C: 000123456789, IFSC: EXMP0001234</span></p>
                <p class="mt-1">Then enter your payment reference/transaction ID below and submit — your plan will be updated once confirmed.</p>
            </div>

            <form action="{{ route('subscription.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Select Plan</label>
                    <select name="requested_plan" required class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
                        <option value="growth">Growth — $19/mo</option>
                        <option value="agency">Agency — $49/mo</option>
                    </select>
                    @error('requested_plan')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Payment Reference / Transaction ID</label>
                    <input type="text" name="payment_reference" required placeholder="e.g. TXN123456789" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono">
                    @error('payment_reference')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="w-full px-5 py-3 text-sm font-black rounded-xl btn-primary">Submit for Approval</button>
            </form>
        </div>
    @endif
</div>
@endsection

