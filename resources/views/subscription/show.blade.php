@extends('layouts.admin')
@section('title', 'Upgrade Plan')
@section('content')

<div class="max-w-5xl mx-auto space-y-8">

    <div>
        <h1 class="text-2xl font-black text-[var(--text-main)]">Upgrade Your Plan</h1>
        <p class="text-sm text-[var(--text-muted)] mt-1">Current plan: <span class="font-bold text-[var(--primary-text)]">{{ ucfirst(auth()->user()->plan) }}</span></p>
    </div>

    @if(session('success'))
        <div class="clavio-card p-4 rounded-xl text-sm text-emerald-600 border border-emerald-500/30 bg-emerald-500/10">
            {{ session('success') }}
        </div>
    @endif

    <!-- Package Detail Cards — same content as the homepage pricing section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Starter -->
        <div class="clavio-card p-6 space-y-4 border border-[var(--border-color)] {{ auth()->user()->plan === 'free' ? 'ring-2 ring-[var(--primary)]' : '' }}">
            <div>
                <span class="text-xs font-black uppercase tracking-wider text-[var(--text-muted)]">Starter</span>
                <div class="flex items-baseline gap-1 mt-1">
                    <span class="text-3xl font-black font-mono text-[var(--text-main)]">$0</span>
                    <span class="text-xs text-[var(--text-muted)] font-bold">/ forever</span>
                </div>
            </div>
            <div class="pt-3 border-t border-[var(--border-color)] space-y-2 text-xs text-[var(--text-main)]">
                <div class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>Up to 5 Active Clients</span></div>
                <div class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>Itemized Invoice Builder</span></div>
                <div class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>Internal Projects Module</span></div>
                <div class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>Printable PDF Exports</span></div>
            </div>
            @if(auth()->user()->plan === 'free')
                <p class="text-center text-[10px] font-black uppercase text-[var(--primary-text)] pt-2">Your Current Plan</p>
            @endif
        </div>

        <!-- Growth -->
        <div class="clavio-card p-6 space-y-4 border-2 border-[var(--primary)] shadow-lg shadow-cyan-500/10 {{ auth()->user()->plan === 'growth' ? 'ring-2 ring-[var(--primary)]' : '' }}">
            <div>
                <span class="text-xs font-black uppercase tracking-wider text-[var(--primary-text)]">Growth Agency</span>
                <div class="flex items-baseline gap-1 mt-1">
                    <span class="text-3xl font-black font-mono text-[var(--text-main)]">$19</span>
                    <span class="text-xs text-[var(--text-muted)] font-bold">/ month</span>
                </div>
                <p class="text-[10px] text-[var(--text-muted)] mt-0.5">or $180/year — save ~20%</p>
            </div>
            <div class="pt-3 border-t border-[var(--border-color)] space-y-2 text-xs text-[var(--text-main)]">
                <div class="flex items-center gap-2"><svg class="w-4 h-4 text-cyan-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>Unlimited Active Clients</span></div>
                <div class="flex items-center gap-2"><svg class="w-4 h-4 text-cyan-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>Unlimited Invoices & Receipts</span></div>
                <div class="flex items-center gap-2"><svg class="w-4 h-4 text-cyan-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>Internal Client Project Tags</span></div>
                <div class="flex items-center gap-2"><svg class="w-4 h-4 text-cyan-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>Client Document Repository</span></div>
                <div class="flex items-center gap-2"><svg class="w-4 h-4 text-cyan-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>Priority Support</span></div>
            </div>
            @if(auth()->user()->plan === 'growth')
                <p class="text-center text-[10px] font-black uppercase text-[var(--primary-text)] pt-2">Your Current Plan</p>
            @endif
        </div>

        <!-- Agency -->
        <div class="clavio-card p-6 space-y-4 border border-[var(--border-color)] {{ auth()->user()->plan === 'agency' ? 'ring-2 ring-[var(--primary)]' : '' }}">
            <div>
                <span class="text-xs font-black uppercase tracking-wider text-[var(--text-muted)]">Scale Agency</span>
                <div class="flex items-baseline gap-1 mt-1">
                    <span class="text-3xl font-black font-mono text-[var(--text-main)]">$49</span>
                    <span class="text-xs text-[var(--text-muted)] font-bold">/ month</span>
                </div>
                <p class="text-[10px] text-[var(--text-muted)] mt-0.5">or $470/year — save ~20%</p>
            </div>
            <div class="pt-3 border-t border-[var(--border-color)] space-y-2 text-xs text-[var(--text-main)]">
                <div class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>Everything in Growth</span></div>
                <div class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>Multi-User Seat Access</span></div>
                <div class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>Custom Invoice Branding</span></div>
                <div class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>Dedicated Success Manager</span></div>
            </div>
            @if(auth()->user()->plan === 'agency')
                <p class="text-center text-[10px] font-black uppercase text-[var(--primary-text)] pt-2">Your Current Plan</p>
            @endif
        </div>
    </div>

    <!-- Simple Upgrade Form -->
    @if($pendingRequest)
        <div class="clavio-card p-6 text-center">
            <p class="text-sm font-bold text-[var(--text-main)]">
                You have a pending request for {{ ucfirst($pendingRequest->requested_plan) }} ({{ ucfirst($pendingRequest->billing_cycle) }}).
            </p>
            <p class="text-xs text-[var(--text-muted)] mt-1">Reference: {{ $pendingRequest->payment_reference }} — awaiting approval.</p>
        </div>
    @else
        <div class="clavio-card p-6 space-y-4 max-w-lg mx-auto">
            <h3 class="text-sm font-extrabold text-[var(--text-main)]">Request an Upgrade</h3>

            <div class="p-4 rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] text-xs text-[var(--text-muted)]">
                <p class="font-bold text-[var(--text-main)] mb-1">Payment Instructions</p>
                <p>Transfer the plan amount to: <span class="font-mono font-bold text-[var(--text-main)]">Bank: Example Bank, A/C: 000123456789, IFSC: EXMP0001234</span></p>
            </div>

            <form action="{{ route('subscription.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Choose Plan</label>
                    <select name="plan_choice" required class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
                        <option value="growth_monthly">Growth — Monthly ($19/mo)</option>
                        <option value="growth_yearly">Growth — Yearly ($180/yr, save ~20%)</option>
                        <option value="agency_monthly">Agency — Monthly ($49/mo)</option>
                        <option value="agency_yearly">Agency — Yearly ($470/yr, save ~20%)</option>
                    </select>
                    @error('plan_choice')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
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
