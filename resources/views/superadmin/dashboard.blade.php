@extends('superadmin.admin')
@section('title', 'Platform Admin')
@section('content')

<div class="space-y-8 animate-fade-in">

    <!-- Header Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[var(--border-color)]">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[var(--text-main)] tracking-tight">Platform Admin</h1>
            <p class="text-xs sm:text-sm text-[var(--text-muted)] mt-1">Manage registered business owners, subscription plans, and account status.</p>
        </div>
        <a href="{{ route('superadmin.tickets') }}" class="px-4 py-2 text-xs font-black rounded-xl btn-primary flex items-center gap-1.5 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Support Tickets
            @if($openTicketCount > 0)
                <span class="px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-black">{{ $openTicketCount }}</span>
            @endif
        </a>
    </div>

    @if(session('success'))
        <div class="clavio-card p-4 rounded-xl text-sm text-emerald-600 border border-emerald-500/30 bg-emerald-500/10">
            {{ session('success') }}
        </div>
    @endif

    <!-- KPI Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <div class="clavio-card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Total Business Owners</span>
                <div class="p-2 rounded-xl bg-[var(--primary-light)] text-[var(--primary-text)]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>
            <div class="mt-3"><span class="text-3xl font-black text-[var(--text-main)] font-mono">{{ $users->count() }}</span></div>
            <p class="text-[11px] text-[var(--text-muted)] mt-2">Registered tenant accounts</p>
        </div>

        <div class="clavio-card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Active Accounts</span>
                <div class="p-2 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
            </div>
            <div class="mt-3"><span class="text-3xl font-black text-emerald-600 dark:text-emerald-400 font-mono">{{ $users->where('account_status', 'active')->count() }}</span></div>
            <p class="text-[11px] text-[var(--text-muted)] mt-2">Can currently log in</p>
        </div>

        <div class="clavio-card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Suspended Accounts</span>
                <div class="p-2 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" x2="19.07" y1="4.93" y2="19.07"/></svg>
                </div>
            </div>
            <div class="mt-3"><span class="text-3xl font-black text-rose-600 dark:text-rose-400 font-mono">{{ $users->where('account_status', 'suspended')->count() }}</span></div>
            <p class="text-[11px] text-[var(--text-muted)] mt-2">Login currently blocked</p>
        </div>

        <div class="clavio-card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[var(--text-muted)]">Open Tickets</span>
                <div class="p-2 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
            </div>
            <div class="mt-3"><span class="text-3xl font-black text-amber-600 dark:text-amber-400 font-mono">{{ $openTicketCount }}</span></div>
            <p class="text-[11px] text-[var(--text-muted)] mt-2">Awaiting your response</p>
        </div>
    </div>

    <!-- Business Owners Table -->
    <div class="clavio-card p-6 space-y-4">
        <div>
            <h3 class="text-base font-extrabold text-[var(--text-main)]">Business Owner Accounts</h3>
            <p class="text-xs text-[var(--text-muted)] mt-0.5">Manage subscription plans and account access.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[var(--border-color)] bg-[var(--bg-main)] text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider">
                        <th class="p-3">Business Owner</th>
                        <th class="p-3">Plan</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-center">Clients</th>
                        <th class="p-3 text-center">Tickets</th>
                        <th class="p-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-color)] text-xs">
                    @forelse($users as $user)
                        <tr>
                            <td class="p-3">
                                <p class="font-bold text-[var(--text-main)]">{{ $user->name }}</p>
                                <p class="text-[var(--text-muted)]">{{ $user->email }}</p>
                                @if($user->company_name)
                                    <p class="text-[var(--text-muted)] text-[10px]">{{ $user->company_name }}</p>
                                @endif
                            </td>
                            <td class="p-3">
                                <form action="{{ route('superadmin.plan', $user) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PUT')
                                    <select name="plan" class="clavio-input text-[11px] px-2 py-1.5 rounded-lg font-bold">
                                        <option value="free" {{ $user->plan === 'free' ? 'selected' : '' }}>Free</option>
                                        <option value="growth" {{ $user->plan === 'growth' ? 'selected' : '' }}>Growth</option>
                                        <option value="agency" {{ $user->plan === 'agency' ? 'selected' : '' }}>Agency</option>
                                    </select>
                                    <button type="submit" class="px-2 py-1.5 text-[10px] font-bold rounded-lg border border-[var(--border-color)] text-[var(--primary-text)] hover:bg-[var(--primary-light)]">Save</button>
                                </form>
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-lg border
                                    {{ $user->account_status === 'active' ? 'bg-emerald-500/10 text-emerald-500 border-emerald-500/30' : 'bg-rose-500/10 text-rose-500 border-rose-500/30' }}">
                                    {{ $user->account_status }}
                                </span>
                            </td>
                            <td class="p-3 text-center font-mono text-[var(--text-main)]">{{ $user->clients_count }}</td>
                            <td class="p-3 text-center font-mono text-[var(--text-main)]">{{ $user->support_tickets_count }}</td>
                            <td class="p-3 text-right">
                                @if($user->account_status === 'active')
                                    <form action="{{ route('superadmin.suspend', $user) }}" method="POST" onsubmit="return confirm('Suspend this account? They will not be able to log in.');">
                                        @csrf
                                        @method('POST')
                                        <button type="submit" class="px-2.5 py-1 text-[11px] font-bold rounded-lg text-rose-500 hover:bg-rose-500/10">Suspend</button>
                                    </form>
                                @else
                                    <form action="{{ route('superadmin.activate', $user) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 text-[11px] font-bold rounded-lg text-emerald-600 hover:bg-emerald-500/10">Reactivate</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-[var(--text-muted)]">No business owners registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
