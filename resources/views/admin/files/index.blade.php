@extends('layouts.admin')

@section('title', 'Files and Documents')
@section('content')

<div class="space-y-6 animate-fade-in">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-[var(--border-color)]">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[var(--text-main)] tracking-tight">Client Files & Documents</h1>
            <p class="text-xs sm:text-sm text-[var(--text-muted)] mt-1">
                Central repository for client contracts, proposals, and design assets.
            </p>
        </div>

        <a href="{{ route('files.create', ['return_url' => url()->full()]) }}"
           class="px-4 py-2.5 text-xs font-black rounded-xl btn-primary flex items-center gap-2 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M5 12h14"/><path d="M12 5v14"/>
            </svg>
            Upload Document
        </a>
    </div>

    {{-- Filter Bar --}}
    <div class="flex items-center justify-between gap-4 flex-wrap clavio-card p-4">
        <div class="flex items-center gap-3 flex-1 min-w-[240px]">
            <label class="text-xs font-bold text-[var(--text-muted)] uppercase tracking-wider whitespace-nowrap">
                Filter Client:
            </label>

            <form method="GET" action="{{ route('files.index') }}" class="w-full sm:w-72">
                <select name="client_id"
                        onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-xs rounded-xl clavio-input font-semibold focus:outline-none focus:border-[var(--primary)]">
                    <option value="all" {{ request('client_id', 'all') === 'all' ? 'selected' : '' }}>
                        All Clients (Grouped View)
                    </option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}"
                            {{ request('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->company ? $client->company . ' (' . $client->name . ')' : $client->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="text-xs font-mono font-bold text-[var(--primary-text)]">
            {{ $files->count() }} total files stored
        </div>
    </div>

    {{-- Files List (Grouped by Client) --}}
    <div class="space-y-6">
        @forelse($grouped as $clientId => $projectsGroup)
            @php
                $client = $projectsGroup->flatten()->first()->client;
            @endphp

            <div class="clavio-card overflow-hidden space-y-3 p-5">
                {{-- Client Header --}}
                <div class="flex items-center justify-between pb-3 border-b border-[var(--border-color)]">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-[var(--primary-light)] text-[var(--primary-text)] font-bold flex items-center justify-center text-xs">📁</div>
                        <div>
                            <h3 class="text-sm font-black text-[var(--text-main)]">
                                {{ $client->company ? $client->company.' ('.$client->name.')' : $client->name }}
                            </h3>
                            <p class="text-[11px] text-[var(--text-muted)]">
                                {{ $projectsGroup->flatten()->count() }} document(s)
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('files.create', ['client_id' => $clientId, 'return_url' => url()->full()]) }}"
                    class="px-2.5 py-1 text-[11px] font-bold rounded-lg border border-[var(--border-color)] text-[var(--primary-text)] hover:bg-[var(--primary-light)]">
                        + Add File
                    </a>
                </div>

                {{-- Projects inside client --}}
                @foreach($projectsGroup as $projectKey => $projectFiles)
                    @php
                        $project = $projectKey !== 'none' ? $projectFiles->first()->project : null;
                    @endphp

                    <div class="space-y-2">
                        <div class="flex items-center justify-between px-1">
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-[var(--text-muted)]">
                                {{ $project?->title ?? 'General / No Project' }}
                                <span class="font-mono text-[10px] ml-1">({{ $projectFiles->count() }})</span>
                            </p>
                        </div>

                        {{-- Files --}}
                        <div class="divide-y divide-[var(--border-color)]">
                            @foreach($projectFiles as $file)
                                @php
                                    $extension = strtoupper(pathinfo($file->original_name, PATHINFO_EXTENSION) ?: 'FILE');
                                    $sizeInMb  = number_format($file->size / 1024 / 1024, 2) . ' MB';
                                @endphp

                                <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-[var(--bg-main)] px-2 rounded-lg transition-colors">
                                    <div class="flex items-center gap-3">
                                        <span class="px-2 py-1 text-[10px] font-mono font-bold uppercase rounded bg-slate-500/10 text-slate-500 border border-slate-500/20">
                                            {{ $extension }}
                                        </span>
                                        <div>
                                            <p class="text-xs font-extrabold text-[var(--text-main)]">
                                                {{ $file->original_name }}
                                            </p>
                                            <p class="text-[10px] text-[var(--text-muted)]">
                                                {{ $sizeInMb }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3 text-xs text-[var(--text-muted)]">
                                        <span class="font-mono text-[11px]">
                                            Uploaded {{ $file->created_at->format('Y-m-d') }}
                                        </span>

                                        <a href="{{ route('files.download', $file) }}"
                                        class="text-[var(--primary-text)] font-bold hover:underline text-[11px]">
                                            Download
                                        </a>

                                        <form action="{{ route('files.destroy', $file) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return openDeleteModal(event, this, '{{ $file->original_name }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-500 font-bold hover:underline text-[11px]">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="clavio-card p-10 text-center space-y-3">
                <p class="text-sm font-bold text-[var(--text-main)]">No documents uploaded for this selection.</p>
                <p class="text-xs text-[var(--text-muted)]">
                    Upload contracts, agreements, or specifications for your clients.
                </p>
                <a href="{{ route('files.create', ['return_url' => url()->full()]) }}"
                   class="px-4 py-2 text-xs font-bold rounded-xl btn-primary inline-flex items-center gap-1.5 mt-2">
                    + Upload Document
                </a>
            </div>
        @endforelse
    </div>

</div>

 <div id="delete-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center p-4"
     style="background: rgba(0,0,0,0.6);">

        <div class="w-full max-w-md rounded-2xl p-6 bg-[var(--bg-card)] border border-[var(--border-color)] shadow-2xl">

            <h2 class="text-lg font-black text-[var(--text-main)]">
                Delete File?
            </h2>

            <p class="text-sm text-[var(--text-muted)] mt-2">
                Are you sure you want to permanently delete
                <span id="delete-file-name" class="font-bold text-[var(--text-main)]"></span>?
            </p>

            <p class="text-xs text-rose-500 font-bold mt-3">
                This will permanently delete the file and all associated data,
                including all other records.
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

        function openDeleteModal(event, form, fileName) {
            event.preventDefault();

            deleteForm = form;

            document.getElementById('delete-file-name').textContent = fileName;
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
