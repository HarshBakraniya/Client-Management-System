@extends('layouts.admin')
@section('title', 'Projects')
@section('content')
    <div class="space-y-6 animate-fade-in">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-[var(--border-color)]">
        <div>
          <h1 class="text-2xl sm:text-3xl font-black text-[var(--text-main)] tracking-tight">Projects Portfolio</h1>
          <p class="text-xs sm:text-sm text-[var(--text-muted)] mt-1">Track active, planned, and completed client engagements across your portfolio.</p>
        </div>
        <a href="{{ route('projects.create', ['return_url' => url()->full()]) }}" id="add-project-standalone-btn" onclick="openAddProjectModal()" class="px-4 py-2.5 text-xs font-black rounded-xl btn-primary flex items-center gap-2 shadow-md">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
          Add New Project
        </a>
      </div>

      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="clavio-card p-4 flex items-center justify-between">
          <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-[var(--text-muted)] block">Total Projects</span>
            <span id="proj-kpi-total" class="text-2xl font-black text-[var(--text-main)] font-mono">{{ $projects->count() }}</span>
          </div>
          <div class="p-2 rounded-xl bg-[var(--primary-light)] text-[var(--primary-text)]">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
          </div>
        </div>
        <div class="clavio-card p-4 flex items-center justify-between">
          <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-[var(--text-muted)] block">Active Engagements</span>
            <span id="proj-kpi-active" class="text-2xl font-black text-cyan-500 font-mono">{{ $projects->where('status', 'active')->count() }}</span>
          </div>
          <div class="p-2 rounded-xl bg-cyan-500/10 text-cyan-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
          </div>
        </div>
        <div class="clavio-card p-4 flex items-center justify-between">
          <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-[var(--text-muted)] block">On Hold</span>
            <span id="proj-kpi-onhold" class="text-2xl font-black text-amber-500 font-mono">{{ $projects->where('status', 'on_hold')->count() }}</span>
          </div>
          <div class="p-2 rounded-xl bg-amber-500/10 text-amber-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="10" x2="10" y1="15" y2="9"/><line x1="14" x2="14" y1="15" y2="9"/></svg>
          </div>
        </div>
        <div class="clavio-card p-4 flex items-center justify-between">
          <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-[var(--text-muted)] block">Completed</span>
            <span id="proj-kpi-completed" class="text-2xl font-black text-emerald-500 font-mono">{{ $projects->where('status', 'completed')->count() }}</span>
          </div>
          <div class="p-2 rounded-xl bg-emerald-500/10 text-emerald-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          </div>
        </div>
      </div>

      <div class="flex items-center justify-between gap-4 flex-wrap">
        <div class="flex items-center gap-2 flex-wrap">
          <span class="text-xs font-bold text-[var(--text-muted)] uppercase tracking-wider mr-1">Status:</span>
          <a href="{{ route('projects.index', request()->except('status')) }}" class="proj-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] hover:border-[var(--border-hover)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all
          {{ !request('status') || request('status') === 'all'
            ? 'btn-primary'
            : 'bg-[var(--bg-card)] text-[var(--text-muted)]' }}
          ">All</a>
          <a href="{{ route('projects.index', array_merge(request()->except('status'), ['status' => 'Active'])) }}" class="proj-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] hover:border-[var(--border-hover)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all
          {{ request('status') === 'Active'
            ? 'btn-primary'
            : 'bg-[var(--bg-card)] text-[var(--text-muted)]' }}
          ">Active</a>
          <a href="{{ route('projects.index', array_merge(request()->except('status'), ['status' => 'On_Hold'])) }}" class="proj-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] hover:border-[var(--border-hover)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all
          {{ request('status') === 'On_Hold'
            ? 'btn-primary'
            : 'bg-[var(--bg-card)] text-[var(--text-muted)]' }}
          ">On Hold</a>
          <a href="{{ route('projects.index', array_merge(request()->except('status'), ['status' => 'Completed'])) }}" class="proj-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] hover:border-[var(--border-hover)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all
          {{ request('status') === 'Completed'
            ? 'btn-primary'
            : 'bg-[var(--bg-card)] text-[var(--text-muted)]' }}
          ">Completed</a>
        </div>

        <div class="flex items-center gap-3">
          
            <form method="GET" action="{{ route('projects.index') }}">

                <input type="hidden" name="status" value="{{ request('status') }}">

                <select
                    name="client_id"
                    onchange="this.form.submit()"
                    class="px-3 py-1.5 text-xs rounded-xl clavio-input font-bold text-[var(--text-main)]"
                >
                    <option value="">All Clients</option>

                    @foreach($clients as $client)
                        <option
                            value="{{ $client->id }}"
                            {{ request('client_id') == $client->id ? 'selected' : '' }}
                        >
                            {{ $client->company
                                ? $client->company . ' (' . $client->name . ')'
                                : $client->name
                            }}
                        </option>
                    @endforeach
                </select>

            </form>
          <div id="projects-count-label" class="text-xs text-[var(--text-muted)] font-mono font-semibold shrink-0">
            Showing {{ $projects->count() }} projects
          </div>
        </div>
      </div>

      <div id="projects-grid-container" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

          @forelse($projects as $project)

              @php
                  $client = $project->client;

                  $clientName = $client
                      ? ($client->company
                          ? $client->company . ' (' . $client->name . ')'
                          : $client->name)
                      : 'Unassigned Client';

                  $statusBadge = 'bg-cyan-500/10 text-cyan-500 border-cyan-500/30';

                  if ($project->status === 'completed') {
                      $statusBadge = 'bg-emerald-500/10 text-emerald-500 border-emerald-500/30';
                  }

                  if ($project->status === 'on_hold') {
                      $statusBadge = 'bg-amber-500/10 text-amber-500 border-amber-500/30';
                  }

                  // If your Project model has invoices relationship
                  $linkedInvoices = $project->invoices ?? collect();

                  $totalInvoiced = $linkedInvoices->sum('total');

               @endphp


              <div class="clavio-card p-5 space-y-4 flex flex-col justify-between group relative">

                  <!-- Project Information -->
                  <div class="space-y-3">

                      <div class="flex items-start justify-between gap-3">

                          <div class="min-w-0">

                              <!-- Status -->
                               
                              <span
                                  class="px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider rounded-lg border {{ $statusBadge }}"
                              >
                                  {{ $project->status }}
                              </span>

                              <!-- Project Title -->
                              <h3
                                  class="text-base font-extrabold text-[var(--text-main)] mt-2 leading-tight break-words"
                              >
                                  {{ $project->title }}
                              </h3>

                          </div>


                          <!-- Edit -->
                          <a
                              href="{{ route('projects.edit', ['project' => $project ,'return_url' => url()->full()]) }}"
                              class="text-[var(--text-muted)] hover:text-[var(--text-main)] text-xs font-bold shrink-0 px-2 py-1 rounded-lg border border-[var(--border-color)] hover:bg-[var(--primary-light)] transition-colors"
                          >
                              Edit
                          </a>

                      </div>


                      <!-- Client Tag -->
                      <div
                          class="p-3 rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] flex items-center justify-between gap-2"
                      >

                          <div class="min-w-0">

                              <span
                                  class="text-[9px] font-extrabold text-[var(--text-muted)] uppercase tracking-wider block"
                              >
                                  Client Account
                              </span>

                              <span
                                  class="text-xs font-bold text-[var(--text-main)] truncate block"
                              >
                                  {{ $clientName }}
                              </span>

                          </div>


                          @if($client)

                              <a
                                  href="{{ route('clients.show', ['client' => $client ,'return_url' => url()->full()]) }}"
                                  class="px-2 py-1 text-[10px] font-extrabold rounded-lg btn-secondary shrink-0"
                              >
                                  Profile
                              </a>

                          @endif

                      </div>

                    <!-- Start & Expected End Date -->
                    <div class="grid grid-cols-2 gap-2 pt-1">

                        <div>
                            <span class="text-[9px] font-extrabold text-[var(--text-muted)] uppercase tracking-wider block">
                                Start Date
                            </span>
                            <span class="text-xs font-bold text-[var(--text-main)]">
                                {{ $project->start_date ? $project->start_date->format('M d, Y') : '—' }}
                            </span>
                        </div>

                        <div>
                            <span class="text-[9px] font-extrabold text-[var(--text-muted)] uppercase tracking-wider block">
                                Expected End
                            </span>
                            <span class="text-xs font-bold text-[var(--text-main)]">
                                {{ $project->expected_end_date ? $project->expected_end_date->format('M d, Y') : '—' }}
                            </span>
                        </div>

                    </div>
                      
                      <!-- Description -->
                      @if($project->description)

                          <p class="text-xs text-[var(--text-muted)] line-clamp-2 leading-relaxed break-words">
                              {{ $project->description }}
                          </p>

                      @else

                          <p class="text-xs text-[var(--text-muted)] italic">
                              No detailed description provided.
                          </p>

                      @endif

                  </div>


                  <!-- Bottom Section -->
                  <div class="pt-3 border-t border-[var(--border-color)] space-y-3">

                      <!-- Invoice Information -->
                      <div class="flex items-center justify-between text-xs gap-2">

                        @php
                            $totalInvoiced = $project->invoices->sum('total');
                        @endphp

                          <span class="text-[var(--text-muted)] font-medium">
                              Invoiced Activity:
                          </span>

                          <span class="font-extrabold font-mono text-[var(--text-main)]">

                              ${{ number_format($totalInvoiced, 2) }}

                              <span class="text-[10px] font-normal text-[var(--text-muted)]">
                                  ({{ $project->invoices->count() }} inv)
                              </span>

                          </span>

                      </div>


                      <!-- Actions -->
                      <div class="flex items-center justify-between gap-2 pt-1">

                          <!-- Create Invoice  -->
                          <a 
                              href="{{ route('invoices.create', [
                                  'client' => $project->client_id,
                                  'project' => $project->id, 
                                  'return_url' => url()->full()
                              ]) }}" 
                              class="px-3 py-1.5 text-xs font-extrabold rounded-lg btn-primary flex items-center gap-1.5 shadow-xs"
                          >

                              <svg
                                  xmlns="http://www.w3.org/2000/svg"
                                  class="w-3.5 h-3.5"
                                  viewBox="0 0 24 24"
                                  fill="none"
                                  stroke="currentColor"
                                  stroke-width="2.5"
                              >
                                  <path d="M5 12h14"/>
                                  <path d="M12 5v14"/>
                              </svg>

                              <span>Create Invoice</span>

                          </a>


                          <!-- Delete -->
                          <form
                              action="{{ route('projects.destroy', $project) }}"
                              method="POST"
                              onsubmit="return openDeleteModal(event, this, '{{ $project->name }}')"
                          >

                              @csrf
                              @method('DELETE')

                              <button
                                  type="submit"
                                  class="px-2.5 py-1.5 text-xs font-bold rounded-lg text-rose-500 hover:bg-rose-500/10 transition-colors"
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
                      No projects found matching your filter criteria.
                  </p>

                  <p class="text-xs text-[var(--text-muted)]">
                      Try adjusting search query or filters, or create a new project record.
                  </p>

                  <a
                      href="{{ route('projects.create') }}"
                      class="px-4 py-2 text-xs font-bold rounded-xl btn-primary inline-flex items-center gap-1.5 mt-2"
                  >
                      + Add New Project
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
                Delete Project?
            </h2>

            <p class="text-sm text-[var(--text-muted)] mt-2">
                Are you sure you want to permanently delete
                <span id="delete-project-name" class="font-bold text-[var(--text-main)]"></span>?
            </p>

            <p class="text-xs text-rose-500 font-bold mt-3">
                This will permanently delete the project and all associated data,
                including invoices, files, and other records.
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

        function openDeleteModal(event, form, projectName) {
            event.preventDefault();

            deleteForm = form;

            document.getElementById('delete-project-name').textContent = projectName;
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
