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
      <button data-status="active" class="client-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all">Active</button>
      <button data-status="archived" class="client-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all">Archived</button>
      <button data-status="all" class="client-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all">All</button>
    </div>

    <div id="clients-count-label" class="text-xs text-[var(--text-muted)] font-mono font-semibold">
      Showing 0 clients
    </div>
  </div>

  <!-- Clients Cards Grid -->
  <div id="clients-grid-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    <!-- Populated by JS -->
  </div>
</div>

<script>
  
</script>

@endsection