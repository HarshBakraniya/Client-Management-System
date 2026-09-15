@extends('superadmin.admin')
@section('title', 'Subscription Requests')
@section('content')

<div class="space-y-8 animate-fade-in">
    <div class="flex items-center justify-between pb-4 border-b border-[var(--border-color)]">
        <h1 class="text-2xl font-black text-[var(--text-main)]">Pending Subscription Requests</h1>
        <a href="{{ route('superadmin.dashboard') }}" class="px-3.5 py-2 text-xs font-bold rounded-xl btn-secondary">← Back to Dashboard</a>
    </div>

    @if(session('success'))
        <div id="success-message" class="px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 text-xs font-bold">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse($requests as $req)
            <div class="clavio-card p-5 flex items-center justify-between gap-4">
                <div>
                    <p class="font-bold text-[var(--text-main)]">{{ $req->user->name }} — {{ $req->user->email }}</p>
                    <p class="text-xs text-[var(--text-muted)] mt-1">
                        Requesting <span class="font-bold text-[var(--primary-text)]">{{ ucfirst($req->requested_plan) }}</span>
                        · Ref: <span class="font-mono">{{ $req->payment_reference }}</span>
                        · {{ $req->created_at->diffForHumans() }}
                    </p>
                </div>
                <div class="flex gap-2 shrink-0">
                    <form action="{{ route('superadmin.subscriptions.approve', $req) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-emerald-500/10 text-emerald-600 border border-emerald-500/30">Approve</button>
                    </form>
                    <form action="{{ route('superadmin.subscriptions.reject', $req) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 text-xs font-bold rounded-lg text-rose-500 hover:bg-rose-500/10">Reject</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="clavio-card p-10 text-center text-[var(--text-muted)] text-sm">No pending requests.</div>
        @endforelse
    </div>
</div>
<script>
    setTimeout(function () {
        const message = document.getElementById('success-message');

        if (message) {
            message.style.opacity = '0';

            setTimeout(function () {
                message.remove();
            }, 200);
        }
    }, 2000);
</script>
@endsection

