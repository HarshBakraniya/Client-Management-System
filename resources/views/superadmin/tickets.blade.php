@extends('superadmin.admin')
@section('title', 'Support Tickets')
@section('content')

<div class="space-y-8 animate-fade-in">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[var(--border-color)]">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[var(--text-main)] tracking-tight">Support Tickets</h1>
            <p class="text-xs sm:text-sm text-[var(--text-muted)] mt-1">Messages submitted by business owners needing assistance.</p>
        </div>
        <a href="{{ route('superadmin.dashboard') }}" class="px-3.5 py-2 text-xs font-bold rounded-xl btn-secondary flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
            Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div id="success-message" class="px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 text-xs font-bold">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse($tickets as $ticket)
            <div class="clavio-card p-6 space-y-4">
                <div class="flex items-start justify-between gap-3 pb-3 border-b border-[var(--border-color)]">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="text-sm font-extrabold text-[var(--text-main)]">{{ $ticket->subject }}</h3>
                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-lg border
                                {{ $ticket->status === 'open' ? 'bg-amber-500/10 text-amber-500 border-amber-500/30' : 'bg-emerald-500/10 text-emerald-500 border-emerald-500/30' }}">
                                {{ $ticket->status }}
                            </span>
                        </div>
                        <p class="text-[11px] text-[var(--text-muted)]">
                            From {{ $ticket->user->name }} ({{ $ticket->user->email }}) — {{ $ticket->created_at->format('M d, Y \a\t g:i A') }}
                        </p>
                    </div>
                </div>

                <p class="text-xs text-[var(--text-body)] bg-[var(--bg-main)] p-3.5 rounded-xl border border-[var(--border-color)]">
                    {{ $ticket->message }}
                </p>

                @if($ticket->status === 'resolved')
                    <div class="p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/30">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-600 mb-1">Your Reply</p>
                        <p class="text-xs text-[var(--text-main)]">{{ $ticket->admin_reply }}</p>
                    </div>
                @else
                    <form action="{{ route('superadmin.tickets.respond', $ticket) }}" method="POST" class="space-y-2">
                        @csrf
                        <textarea name="admin_reply" rows="3" required placeholder="Type your reply..."
                            class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input"></textarea>
                        <button type="submit" class="px-4 py-2 text-xs font-black rounded-xl btn-primary">
                            Send Reply & Mark Resolved
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="clavio-card p-10 text-center text-[var(--text-muted)] text-sm">
                No support tickets yet.
            </div>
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
