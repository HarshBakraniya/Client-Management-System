@extends('layouts.admin')

@section('title', 'Upload Document')
@section('content')

<div class="fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop">
    <div class="clavio-card max-w-lg w-full p-6 space-y-5 animate-scale-up">

        {{-- Header --}}
        <div class="flex items-center justify-between pb-3 border-b border-[var(--border-color)]">
            <h3 class="text-lg font-black text-[var(--text-main)]">Upload Client Document</h3>
            <a href="{{ request('return_url', route('files.index')) }}"
               class="text-[var(--text-muted)] hover:text-[var(--text-main)] text-xl font-bold">&times;</a>
        </div>

        <form action="{{ route('files.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            {{-- Client --}}
            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">
                    Target Client *
                </label>
                <select name="client_id" required
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
                    <option value="">Select a client</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}"
                            {{ old('client_id', request('client_id')) == $client->id ? 'selected' : '' }}>
                            {{ $client->company ? $client->company . ' (' . $client->name . ')' : $client->name }}
                        </option>
                    @endforeach
                </select>
                @error('client_id')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">
                    Project (optional)
                </label>

                @if(!empty($targetProject))
                    <input type="text"
                        value="{{ $targetProject->title }}"
                        readonly
                        disabled
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold opacity-60 cursor-not-allowed">
                    <input type="hidden" name="project_id" value="{{ $targetProject->id }}">
                @else
                    <select id="file-project"
                            name="project_id"
                            data-current-project="{{ old('project_id', request('project_id')) }}"
                            class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
                        <option value="">-- None / General Engagement --</option>
                    </select>
                @endif
            </div>

            {{-- Display Title (optional – you can remove if not needed) --}}
            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">
                    Document Display Title
                </label>
                <input type="text" name="display_title"
                       value="{{ old('display_title') }}"
                       placeholder="e.g. Master Services Agreement 2026"
                       class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
                <p class="text-[10px] text-[var(--text-muted)] mt-1">
                    Optional. If left empty, the original filename will be used.
                </p>
            </div>

            {{-- File Upload --}}
            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">
                    File *
                </label>

                <div class="p-4 border-2 border-dashed border-[var(--border-color)] rounded-xl text-center space-y-2 hover:border-[var(--primary)] transition-colors">
                    <input type="file" name="file" id="file-input" required
                           accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.zip"
                           class="hidden"
                           onchange="document.getElementById('file-label').textContent = this.files[0] ? this.files[0].name : 'No file chosen'">

                    <p class="text-xs text-[var(--text-muted)]">Click to select a file from your device</p>

                    <button type="button"
                            onclick="document.getElementById('file-input').click()"
                            class="px-3 py-1.5 text-xs font-bold rounded-lg border border-[var(--border-color)] text-[var(--primary-text)] hover:bg-[var(--primary-light)]">
                        Choose File...
                    </button>

                    <p id="file-label" class="text-[10px] font-mono text-emerald-600 dark:text-emerald-400 font-bold">
                        No file chosen
                    </p>
                </div>

                @error('file')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror

                <p class="text-[10px] text-[var(--text-muted)] mt-1">
                    Allowed: PDF, DOC, DOCX, PNG, JPG, ZIP (Max 10MB)
                </p>
            </div>

            {{-- Actions --}}
            <div class="pt-3 border-t border-[var(--border-color)] flex items-center justify-end gap-3">
                <a href="{{ request('return_url', route('files.index')) }}"
                   class="px-4 py-2 text-xs font-bold rounded-xl btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-2 text-xs font-black rounded-xl btn-primary">
                    Save Document
                </button>
            </div>
        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const allProjects = @json($projects ?? []);
        const clientSelect = document.getElementById('file-client') || document.querySelector('select[name="client_id"]');
        const projectSelect = document.getElementById('file-project');

        if (!clientSelect || !projectSelect) return;

        const currentProjectId = projectSelect.dataset.currentProject || '';

        function populateProjects() {
            const clientId = clientSelect.value;
            const list = allProjects.filter(p => String(p.client_id) === String(clientId));

            let html = '<option value="">-- None / General Engagement --</option>';
            list.forEach(p => {
                const selected = String(p.id) === String(currentProjectId) ? 'selected' : '';
                html += `<option value="${p.id}" ${selected}>${p.title}${p.status ? ' (' + p.status + ')' : ''}</option>`;
            });

            projectSelect.innerHTML = html;

            if (currentProjectId) {
                projectSelect.value = currentProjectId;
            }
        }

        clientSelect.addEventListener('change', populateProjects);
        populateProjects();
    });
</script>
@endpush