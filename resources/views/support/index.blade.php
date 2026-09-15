@extends('layouts.admin')
@section('title', 'Help & Support')
@section('content')

<div class="max-w-2xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-black text-[var(--text-main)]">Help & Support</h1>
        <p class="text-sm text-[var(--text-muted)] mt-1">Have an issue or question? Send us a message and we'll get back to you.</p>
    </div>

    @if(session('success'))
        <div id="success-message" class="px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 text-xs font-bold">
            {{ session('success') }}
        </div>
    @endif

    <!-- New Ticket Form -->
    <div class="clavio-card p-6 space-y-4">
        <h3 class="text-sm font-extrabold text-[var(--text-main)]">Submit a New Ticket</h3>
        <form action="{{ route('support.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Subject</label>
                <input type="text" name="subject" required value="{{ old('subject') }}" placeholder="e.g. Invoice totals not calculating correctly"
                    class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
                @error('subject')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Message</label>
                <textarea name="message" rows="4" required placeholder="Describe your issue in detail..."
                    class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input">{{ old('message') }}</textarea>
                @error('message')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="px-5 py-2.5 text-xs font-black rounded-xl btn-primary">Send Message</button>
        </form>
    </div>

    <!-- Ticket History -->
    <div class="space-y-4">
        <h3 class="text-sm font-extrabold text-[var(--text-main)]">Your Previous Tickets</h3>

        @forelse($tickets as $ticket)
            <div class="clavio-card p-5 space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <h4 class="text-sm font-bold text-[var(--text-main)]">{{ $ticket->subject }}</h4>
                    <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-lg border
                        {{ $ticket->status === 'open' ? 'bg-amber-500/10 text-amber-500 border-amber-500/30' : 'bg-emerald-500/10 text-emerald-500 border-emerald-500/30' }}">
                        {{ $ticket->status }}
                    </span>
                </div>
                <p class="text-xs text-[var(--text-muted)]">{{ $ticket->created_at->format('M d, Y \a\t g:i A') }}</p>
                <p class="text-xs text-[var(--text-body)] bg-[var(--bg-main)] p-3 rounded-xl border border-[var(--border-color)]">
                    {{ $ticket->message }}
                </p>

                @if($ticket->admin_reply)
                    <div class="p-3 rounded-xl bg-cyan-500/10 border border-cyan-500/30">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-cyan-400 mb-1">Support Reply</p>
                        <p class="text-xs text-[var(--text-main)]">{{ $ticket->admin_reply }}</p>
                    </div>
                @endif
            </div>
        @empty
            <div class="clavio-card p-8 text-center text-[var(--text-muted)] text-sm">
                You haven't submitted any tickets yet.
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
