@extends('layouts.admin')

@section('title', 'Clients')

@section('content')

<div class="space-y-6 animate-fade-in">
  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-[var(--border-color)]">
    <div>
      <h1 class="text-2xl sm:text-3xl font-black text-[var(--text-main)] tracking-tight">Clients Directory</h1>
      <p class="text-xs sm:text-sm text-[var(--text-muted)] mt-1">Manage client accounts, contact details, and organization metadata.</p>
    </div>
    <a href="{{ route('clients.create', ['return_url' => url()->full()]) }}" class="px-4 py-2.5 text-xs font-black rounded-xl btn-primary flex items-center gap-2 shadow-md">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
      Add New Client
    </a>
  </div>

  <!-- Filters Row -->
  <div class="flex items-center justify-between gap-4 flex-wrap">
    <div class="flex items-center gap-2">
      <span class="text-xs font-bold text-[var(--text-muted)] uppercase tracking-wider mr-1">Status:</span>
      <a href="{{ route('clients.active-filter') }}" data-status="active" class="client-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] hover:border-[var(--border-hover)]  bg-[var(--bg-card)] text-[var(--text-muted)] transition-all  
      {{ $filter === 'active'
        ? 'btn-primary'
        : 'border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)]'
        }} ">Active</a>
      <a href="{{ route('clients.archived-filter') }}" data-status="archived" class="client-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] hover:border-[var(--border-hover)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all
       {{ $filter === 'archived'
        ? 'btn-primary'
        : 'border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)]'
        }}">Archived</a>
      <a href="{{ route('clients.index') }}" data-status="all" class="client-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] hover:border-[var(--border-hover)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all
      {{ $filter === 'all'
        ? 'btn-primary'
        : 'border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)]'
        }} ">All</a>
    </div>

    <div id="clients-count-label" class="text-xs text-[var(--text-muted)] font-mono font-semibold">
      Showing {{ $clients->count() }} clients
    </div>
  </div>

  <!-- Clients Cards Grid -->
  <div id="clients-grid-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

    @forelse($clients as $client)

        @php
            $isArchived = $client->status === 'archived';
        @endphp

        <div
            class="clavio-card p-5 space-y-4 flex flex-col justify-between group relative client-card"
            data-status="{{ $client->status }}"
            data-name="{{ strtolower($client->name) }}"
            data-company="{{ strtolower($client->company ?? '') }}"
            data-email="{{ strtolower($client->email ?? '') }}"
        >

            <!-- Client Information -->
            <div class="space-y-3">

                <div class="flex items-start justify-between gap-3">

                    <div>

                        <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider rounded-md bg-[var(--primary-light)] text-[var(--primary-text)] font-mono">
                            {{ $client->client_type ?? 'Client' }}
                        </span>

                        <h3 class="text-base font-extrabold text-[var(--text-main)] mt-1.5 leading-snug">
                            {{ $client->name }}
                        </h3>

                        @if($client->company)
                            <p class="text-xs font-bold text-[var(--primary-text)]">
                                {{ $client->company }}
                            </p>
                        @endif

                    </div>

                    <!-- Status -->
                    <span class="px-2 py-1 text-[10px] font-extrabold uppercase tracking-wider rounded-lg border
                        {{ $isArchived
                            ? 'bg-slate-500/10 text-slate-500 border-slate-500/20'
                            : 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/30'
                        }}">

                        {{ $client->status }}

                    </span>

                </div>


                <!-- Contact Details -->
                <div class="space-y-1.5 pt-2 border-t border-[var(--border-color)] text-xs text-[var(--text-body)]">

                    <!-- Email -->
                    <div class="flex items-center gap-2">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-3.5 h-3.5 text-[var(--text-muted)] shrink-0"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <rect width="20" height="16" x="2" y="4" rx="2"/>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>

                        </svg>

                        <a
                            href="mailto:{{ $client->email }}"
                            class="hover:underline text-[var(--text-main)] truncate"
                        >
                            {{ $client->email }}
                        </a>

                    </div>


                    <!-- Phone -->
                    @if($client->phone)

                        <div class="flex items-center gap-2">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-3.5 h-3.5 text-[var(--text-muted)] shrink-0"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2
                                19.79 19.79 0 0 1-8.63-3.07
                                19.5 19.5 0 0 1-6-6
                                19.79 19.79 0 0 1-3.07-8.67
                                A2 2 0 0 1 4.11 2h3
                                a2 2 0 0 1 2 1.72
                                12.84 12.84 0 0 0 .7 2.81
                                2 2 0 0 1-.45 2.11L8.09 9.91
                                a16 16 0 0 0 6 6l1.27-1.27
                                a2 2 0 0 1 2.11-.45
                                12.84 12.84 0 0 0 2.81.7
                                A2 2 0 0 1 22 16.92z"/>

                            </svg>

                            <span class="text-[var(--text-muted)] font-mono">
                                {{ $client->phone }}
                            </span>

                        </div>

                    @endif


                    <!-- Tax ID -->
                    @if($client->tax_id)

                        <div class="flex items-center gap-2 text-[11px] font-mono text-[var(--text-muted)]">

                            <span class="font-bold uppercase text-[9px] px-1.5 py-0.5 rounded bg-[var(--bg-main)] border border-[var(--border-color)]">
                                Tax ID
                            </span>

                            <span class="font-bold text-[var(--text-main)]">
                                {{ $client->tax_id }}
                            </span>

                        </div>

                    @endif

                </div>


                <!-- Notes -->
                @if($client->notes)

                  <div class="block w-full min-w-0">
                      <p class="text-[11px] text-[var(--text-muted)] line-clamp-2 whitespace-normal break-words italic bg-[var(--bg-main)] p-2.5 rounded-lg border border-[var(--border-color)]">
                          "{{ $client->notes }}"
                      </p>
                  </div>

                @endif

            </div>


            <!-- Bottom Actions -->
            <div class="flex items-center justify-between pt-3 border-t border-[var(--border-color)] gap-2 flex-wrap sm:flex-nowrap whitespace-nowrap">

                <!-- Projects / Documents -->
                <div class="flex items-center gap-1.5 mr-auto">

                    <a href="{{ route('clients.show', ['client' => $client ,'return_url' => url()->full()]) }}"
                        class="px-2 py-1 text-[11px] font-extrabold rounded-lg bg-[var(--primary-light)] text-[var(--primary-text)] hover:bg-[var(--primary-border)] transition-colors flex items-center gap-1 shadow-xs"
                    >


                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-3.5 h-3.5 shrink-0"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.5">

                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>

                        </svg>

                        <span>
                            Projects ({{ $client->projects->count() }})
                        </span>

                    </a>


                    <a href="{{ route('clients.show', ['client' => $client ,'return_url' => url()->full()]) }}"
                        class="px-1.5 py-1 text-[11px] font-extrabold rounded-lg border border-[var(--border-color)] text-[var(--primary-text)] hover:bg-[var(--primary-light)] transition-colors flex items-center gap-1 shadow-xs"
                    >

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-3.5 h-3.5 shrink-0"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.5">

                            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                            <path d="M14 2v4a2 2 0 0 0 2 2h4"/>

                        </svg>

                        <span>
                            Docs ({{ $client->files->count() }})
                        </span>

                    </a>

                </div>


                <!-- Client Actions -->
                <div class="flex items-center gap-1">

                    <!-- Edit -->
                    <a
                        href="{{ route('clients.edit', $client) }}"
                        class="px-2 py-1 text-[11px] font-bold rounded-lg border border-[var(--border-color)] text-[var(--primary-text)] hover:bg-[var(--primary-light)] transition-colors"
                    >
                        Edit
                    </a>


                    <!-- Archive -->
                     @if($client->status === 'active' )
                    <form
                        action="{{ route('clients.archive', $client) }}"
                        method="POST"
                        class="inline"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="px-2 py-1 text-[11px] font-bold rounded-lg border border-[var(--border-color)] text-[var(--text-muted)] hover:text-[var(--text-main)] transition-colors"
                        >

                            Archive

                        </button>

                    </form>
                    @else
                    <form
                        action="{{ route('clients.active', $client) }}"
                        method="POST"
                        class="inline"
                    >

                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="px-2 py-1 text-[11px] font-bold rounded-lg border border-[var(--border-color)] text-[var(--text-muted)] hover:text-[var(--text-main)] transition-colors"
                        >

                            Reactivate

                        </button>

                    </form>
                    @endif


                    <!-- Delete -->
                    <!-- We will implement this properly later -->
                    <form
                        action="{{ route('clients.destroy', $client) }}"
                        method="POST"
                        class="inline"
                        onsubmit="return openDeleteModal(event, this, '{{ $client->name }}')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="px-1.5 py-1 text-[11px] font-bold rounded-lg text-rose-500 hover:bg-rose-500/10 transition-colors"
                        >
                            Delete
                        </button>
                    </form>



                </div>

            </div>

        </div>

    @empty

        <div class="col-span-full clavio-card p-10 text-center space-y-3">

            <p class="text-sm font-bold text-[var(--text-main)]">
                No clients found.
            </p>

            <p class="text-xs text-[var(--text-muted)]">
                Add a new client record to get started.
            </p>

            <a
                href="{{ route('clients.create', ['return_url' => url()->full()]) }}"
                class="px-4 py-2 text-xs font-bold rounded-xl btn-primary inline-flex items-center gap-1.5 mt-2"
            >
                + Add New Client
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
            Delete Client?
        </h2>

        <p class="text-sm text-[var(--text-muted)] mt-2">
            Are you sure you want to permanently delete
            <span id="delete-client-name" class="font-bold text-[var(--text-main)]"></span>?
        </p>

        <p class="text-xs text-rose-500 font-bold mt-3">
            This will permanently delete the client and all associated data,
            including invoices, files, projects, and other records.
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

<script>
  
</script>

@endsection

@push('scripts')
<script>

        let deleteForm = null;

        function openDeleteModal(event, form, clientName) {
            event.preventDefault();

            deleteForm = form;

            document.getElementById('delete-client-name').textContent = clientName;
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

