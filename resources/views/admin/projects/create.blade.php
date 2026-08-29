@extends('layouts.admin')

@section('title', 'Add Projects')

@section('content')
<div class="fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop">
    <div class="clavio-card max-w-md w-full p-6 space-y-5 animate-scale-up">
        <div class="flex items-center justify-between pb-3 border-b border-[var(--border-color)]">
            <div>
            <h3 class="text-base font-black text-[var(--text-main)]">Add New Project</h3>
            <p class="text-[11px] text-[var(--text-muted)]">Select a client account to associate with this project.</p>
            </div>
            <a href="{{ request('return_url', route('projects.index')) }}" class="modal-close-btn text-[var(--text-muted)] hover:text-[var(--text-main)] text-xl font-bold">&times;</a>
        </div>

        <form action="{{ route('projects.store') }}" method="POST" id="add-project-form" class="space-y-4">
            @csrf

            @if($targetClient)
                <p class="text-[11px] text-[var(--text-muted)] mb-1">
                    Client: <span class="font-bold text-[var(--text-main)]">{{ $targetClient->company ?: $targetClient->name }}</span>
                </p>
                <input type="hidden" name="client_id" value="{{ $targetClient->id }}">
            @else
                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Select Client Account *</label>
                    <select id="proj-client-id" name="client_id" required class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
                        <option value="">Select a client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->company ? $client->company . ' (' . $client->name . ')' : $client->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            @endif
           
            <div>
            <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Project Title *</label>
            <input type="text" name="title" value="{{ old('title') }}" id="proj-title" placeholder="e.g. Website Redesign & Infrastructure" required class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold" />
            @error('title')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">
                        Start Date
                    </label>
                    <input type="date"
                        name="start_date"
                        value="{{ old('start_date', now()->format('Y-m-d')) }}"
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono">
                    @error('start_date')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">
                        Expected End Date
                    </label>
                    <input type="date"
                        name="expected_end_date"
                        value="{{ old('expected_end_date', now()->addDays(90)->format('Y-m-d')) }}"
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-mono">
                    @error('expected_end_date')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
            <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Short Description (Optional)</label>
            <textarea name="description" id="proj-desc" rows="3" placeholder="Brief scope summary or engagement deliverables..." class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input">{{ old('description') }}</textarea>
            @error('description')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
            <label class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)] block mb-1">Status *</label>
            <select name="status" id="proj-status" class="w-full px-3.5 py-2.5 text-xs rounded-xl clavio-input font-bold">
                <option
                        value="active"
                        {{ old('status', 'active') === 'active' ? 'selected' : '' }}
                    >
                        Active
                    </option>

                    <option
                        value="on_hold"
                        {{ old('status', 'on_hold') === 'on-hold' ? 'selected' : '' }}
                    >
                        On Hold
                    </option>

                    <option
                        value="completed"
                        {{ old('status', 'completed') === 'completed' ? 'selected' : '' }}
                    >
                        Completed
                    </option>
            </select>
            @error('status')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="pt-3 border-t border-[var(--border-color)] flex items-center justify-end gap-3">
            <a href="{{ request('return_url', route('projects.index')) }}" type="button" class="modal-close-btn px-4 py-2 text-xs font-bold rounded-xl btn-secondary">Cancel</a>
            <button type="submit" class="px-5 py-2 text-xs font-black rounded-xl btn-primary">Save Project</button>
            </div>
        </form>
    </div>
</div>
@endsection