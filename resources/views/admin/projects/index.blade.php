@extends('layouts.admin')
@section('title', 'Projects')
@section('content')
    <div class="space-y-6 animate-fade-in">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-[var(--border-color)]">
        <div>
          <h1 class="text-2xl sm:text-3xl font-black text-[var(--text-main)] tracking-tight">Projects Portfolio</h1>
          <p class="text-xs sm:text-sm text-[var(--text-muted)] mt-1">Track active, planned, and completed client engagements across your portfolio.</p>
        </div>
        <button id="add-project-standalone-btn" onclick="openAddProjectModal()" class="px-4 py-2.5 text-xs font-black rounded-xl btn-primary flex items-center gap-2 shadow-md">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
          Add New Project
        </button>
      </div>

      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="clavio-card p-4 flex items-center justify-between">
          <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-[var(--text-muted)] block">Total Projects</span>
            <span id="proj-kpi-total" class="text-2xl font-black text-[var(--text-main)] font-mono">0</span>
          </div>
          <div class="p-2 rounded-xl bg-[var(--primary-light)] text-[var(--primary-text)]">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
          </div>
        </div>
        <div class="clavio-card p-4 flex items-center justify-between">
          <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-[var(--text-muted)] block">Active Engagements</span>
            <span id="proj-kpi-active" class="text-2xl font-black text-cyan-500 font-mono">0</span>
          </div>
          <div class="p-2 rounded-xl bg-cyan-500/10 text-cyan-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
          </div>
        </div>
        <div class="clavio-card p-4 flex items-center justify-between">
          <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-[var(--text-muted)] block">On Hold</span>
            <span id="proj-kpi-onhold" class="text-2xl font-black text-amber-500 font-mono">0</span>
          </div>
          <div class="p-2 rounded-xl bg-amber-500/10 text-amber-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="10" x2="10" y1="15" y2="9"/><line x1="14" x2="14" y1="15" y2="9"/></svg>
          </div>
        </div>
        <div class="clavio-card p-4 flex items-center justify-between">
          <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-[var(--text-muted)] block">Completed</span>
            <span id="proj-kpi-completed" class="text-2xl font-black text-emerald-500 font-mono">0</span>
          </div>
          <div class="p-2 rounded-xl bg-emerald-500/10 text-emerald-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          </div>
        </div>
      </div>

      <div class="flex items-center justify-between gap-4 flex-wrap">
        <div class="flex items-center gap-2 flex-wrap">
          <span class="text-xs font-bold text-[var(--text-muted)] uppercase tracking-wider mr-1">Status:</span>
          <button data-proj-status="all" class="proj-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all">All</button>
          <button data-proj-status="Active" class="proj-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all">Active</button>
          <button data-proj-status="On Hold" class="proj-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all">On Hold</button>
          <button data-proj-status="Completed" class="proj-filter-btn px-3.5 py-1.5 text-xs font-semibold rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] text-[var(--text-muted)] transition-all">Completed</button>
        </div>

        <div class="flex items-center gap-3">
          <select id="projects-client-filter" class="px-3 py-1.5 text-xs rounded-xl clavio-input font-bold text-[var(--text-main)]">
            <option value="all">All Clients</option>
          </select>
          <div id="projects-count-label" class="text-xs text-[var(--text-muted)] font-mono font-semibold shrink-0">
            Showing 0 projects
          </div>
        </div>
      </div>

      <div id="projects-grid-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5"></div>
    </div>
@endsection