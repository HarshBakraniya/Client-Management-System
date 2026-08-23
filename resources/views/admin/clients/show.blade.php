@extends('layouts.admin')
@section('title', 'Projects and Files')
@section('content')

<div class="fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop">
<div class="clavio-card max-w-3xl w-full p-6 space-y-6 animate-scale-up max-h-[90vh] overflow-y-auto">

    {{-- ===================== Client Header ===================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[var(--border-color)]">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider rounded-md bg-[var(--primary-light)] text-[var(--primary-text)] font-mono">
                    {{ $client->client_type }}
                </span>

                <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider rounded-md border
                    {{ $client->status === 'archived'
                        ? 'bg-slate-500/10 text-slate-500 border-slate-500/20'
                        : 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/30' }}">
                    {{ $client->status }}
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-black text-[var(--text-main)] mt-1.5 tracking-tight">
                {{ $client->name }}
            </h2>

            @if($client->company)
                <p class="text-xs font-bold text-[var(--primary-text)]">
                    {{ $client->company }}
                </p>
            @endif
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('clients.edit', ['client' => $client ,'return_url' => url()->full()]) }}" onclick="openEditClientModal('{{ $client->id }}')"
                    class="px-3 py-1.5 text-xs font-bold rounded-xl border border-[var(--border-color)] text-[var(--primary-text)] hover:bg-[var(--primary-light)]">
                Edit Client
            </a>
            <a href="{{ request('return_url', route('clients.index')) }}" class="modal-close-btn text-[var(--text-muted)] hover:text-[var(--text-main)] text-xl font-bold px-2">
                &times;
            </a>
        </div>
    </div>

    {{-- ===================== Contact Metadata Bar ===================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-3.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] text-xs">
        <div>
            <span class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider block mb-0.5">Email</span>
            <a href="mailto:{{ $client->email }}"
               class="font-bold text-[var(--text-main)] hover:underline truncate block">
                {{ $client->email }}
            </a>
        </div>

        <div>
            <span class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider block mb-0.5">Phone</span>
            <span class="font-bold text-[var(--text-main)] font-mono">
                {{ $client->phone ?: 'N/A' }}
            </span>
        </div>

        <div>
            <span class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider block mb-0.5">Tax ID / VAT</span>
            <span class="font-bold text-[var(--text-main)] font-mono">
                {{ $client->tax_id ?: 'N/A' }}
            </span>
        </div>
    </div>

    {{-- ===================== Projects Section ===================== --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-[var(--border-color)]">
            <div>
                <h3 class="text-base font-extrabold text-[var(--text-main)] flex items-center gap-2">
                    <span>Projects</span>
                    <span class="px-2 py-0.5 rounded-full bg-[var(--primary-light)] text-[var(--primary-text)] font-mono text-[10px] font-bold">
                        {{ $projects->count() }}
                    </span>
                </h3>
                <p class="text-xs text-[var(--text-muted)] mt-0.5">
                    Internal engagements and active project deliverables for this client.
                </p>
            </div>

            <a href="{{ route('projects.create', ['return_url' => url()->full()]) }}" onclick="openAddProjectModal('{{ $client->id }}')"
                    class="px-3.5 py-2 text-xs font-black rounded-xl btn-primary flex items-center gap-1.5 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M5 12h14"/><path d="M12 5v14"/>
                </svg>
                Add Project
            </a>
        </div>

        {{-- Projects List --}}
        @if($projects->isEmpty())
            <div class="p-6 text-center rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] space-y-2">
                <p class="text-xs font-bold text-[var(--text-main)]">No projects created for this client yet.</p>
                <p class="text-[11px] text-[var(--text-muted)]">Click "Add Project" above to create an active or planned project.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($projects as $p)
                    @php
                        $badgeColor = match($p->status) {
                            'On Hold'   => 'bg-slate-500/10 text-slate-500 dark:text-slate-400 border-slate-500/30',
                            'Completed' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/30',
                            default     => 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/30',
                        };
                    @endphp

                    <div class="p-4 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] space-y-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-[var(--primary-border)] transition-colors">
                        <div class="space-y-1 max-w-xl">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <h4 class="text-sm font-extrabold text-[var(--text-main)]">
                                    {{ $p->title }}
                                </h4>
                                <span class="px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider rounded-full border {{ $badgeColor }}">
                                    {{ $p->status }}
                                </span>
                            </div>

                            @if($p->description)
                                <p class="text-xs text-[var(--text-muted)] line-clamp-2 leading-relaxed">
                                    {{ $p->description }}
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-[var(--border-color)]">
                            <a href="{{ route('projects.edit', ['project' => $p ,'return_url' => url()->full()]) }}" onclick="openEditProjectModal('{{ $p->id }}')"
                                    class="px-3 py-1.5 text-xs font-bold rounded-lg border border-[var(--border-color)] text-[var(--primary-text)] hover:bg-[var(--primary-light)] transition-colors">
                                Edit
                            </a>
                            <button onclick="deleteProjectRecord('{{ $p->id }}', '{{ $client->id }}')"
                                    class="px-2.5 py-1.5 text-xs font-bold rounded-lg text-rose-500 hover:bg-rose-500/10 transition-colors">
                                Delete
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ===================== Files & Documents Section ===================== --}}
    <div class="space-y-4 pt-2 border-t border-[var(--border-color)]">
        <div class="flex items-center justify-between pb-2 border-b border-[var(--border-color)]">
            <div>
                <h3 class="text-base font-extrabold text-[var(--text-main)] flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[var(--primary-text)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                        <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                    </svg>
                    <span>Files & Documents</span>
                    <span class="px-2 py-0.5 rounded-full bg-[var(--primary-light)] text-[var(--primary-text)] font-mono text-[10px] font-bold">
                        {{ $files->count() }}
                    </span>
                </h3>
                <p class="text-xs text-[var(--text-muted)] mt-0.5">
                    Contracts, specs, agreements, and uploaded files for this client.
                </p>
            </div>

            <button onclick="openAddFileModal('{{ $client->id }}')"
                    class="px-3.5 py-2 text-xs font-black rounded-xl btn-primary flex items-center gap-1.5 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14"/><path d="M5 12h14"/>
                </svg>
                Upload Document
            </button>
        </div>

        {{-- Files List --}}
        @if($files->isEmpty())
            <div class="p-6 text-center rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] space-y-2">
                <p class="text-xs font-bold text-[var(--text-main)]">No documents uploaded for this client yet.</p>
                <p class="text-[11px] text-[var(--text-muted)]">Click "Upload Document" above to attach contracts or specs.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($files as $f)
                    <div class="p-3.5 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-[var(--primary-border)] transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-[var(--primary-light)] text-[var(--primary-text)] font-mono font-black text-[10px] flex items-center justify-center shrink-0 border border-[var(--primary-border)]">
                                {{ strtoupper($f->file_type ?? 'PDF') }}
                            </div>
                            <div>
                                <h4 class="text-xs font-extrabold text-[var(--text-main)] font-mono">
                                    {{ $f->file_name }}
                                </h4>
                                <p class="text-[11px] text-[var(--text-muted)] mt-0.5 flex items-center gap-2">
                                    <span>Uploaded: {{ $f->uploaded_date }}</span>
                                    <span>•</span>
                                    <span>{{ $f->file_size }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-[var(--border-color)]">
                            <button onclick="downloadOrViewDocument('{{ $f->id }}', '{{ $f->file_name }}')"
                                    class="px-3 py-1.5 text-xs font-bold rounded-lg border border-[var(--border-color)] text-[var(--primary-text)] hover:bg-[var(--primary-light)] transition-colors flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7 10 12 15 17 10"/>
                                    <line x1="12" x2="12" y1="15" y2="3"/>
                                </svg>
                                View / Download
                            </button>
                            <button onclick="deleteClientFileRecord('{{ $f->id }}', '{{ $client->id }}')"
                                    class="px-2.5 py-1.5 text-xs font-bold rounded-lg text-rose-500 hover:bg-rose-500/10 transition-colors">
                                Delete
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Close button --}}
    <div class="pt-3 border-t border-[var(--border-color)] flex justify-end">
        <a href="{{ request('return_url', route('clients.index')) }}" class="modal-close-btn px-4 py-2 text-xs font-bold rounded-xl btn-secondary">
            Close
        </a>
    </div>
</div>
</div>

@endsection
