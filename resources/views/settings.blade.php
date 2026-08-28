@extends('layouts.admin')
@section('title', 'Settings')
@section('content')
<div class="max-w-3xl mx-auto space-y-6 animate-fade-in">
  <!-- Header -->
  <div class="pb-2 border-b border-[var(--border-color)]">
    <h1 class="text-2xl sm:text-3xl font-black text-[var(--text-main)] tracking-tight">Platform Settings</h1>
    <p class="text-xs sm:text-sm text-[var(--text-muted)] mt-1">Workspace configurations, visual theme controls, and account details.</p>
  </div>

  <!-- Settings Cards -->
  <div class="clavio-card p-6 space-y-6">
    <div class="flex items-center gap-3 pb-4 border-b border-[var(--border-color)]">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-400 to-teal-300 text-slate-950 flex items-center justify-center font-black text-xl">
        C
      </div>
      <div>
        <h2 class="text-base font-extrabold text-[var(--text-main)]">Clavio Workspace Profile</h2>
        <p class="text-xs text-[var(--text-muted)]">System parameters and billing defaults.</p>
      </div>
    </div>

    <!-- Theme Preference Selection -->
    <div class="p-4 rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] space-y-3">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="text-xs font-black uppercase tracking-wider text-[var(--text-main)]">Appearance Mode</h3>
          <p class="text-xs text-[var(--text-muted)] mt-0.5">Switch between crisp light mode and deep navy dark mode.</p>
        </div>
        <button id="settings-theme-toggle-btn" data-theme-toggle class="px-4 py-2 text-xs font-bold rounded-xl btn-secondary flex items-center gap-2">
          <span class="dark:hidden">🌙 Switch to Dark Theme</span>
          <span class="hidden dark:inline">☀️ Switch to Light Theme</span>
        </button>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs font-mono">
      <div class="p-3.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] space-y-1">
        <span class="text-[var(--text-muted)] uppercase text-[10px] font-bold block">Organization Name</span>
        <span class="text-[var(--text-main)] font-bold">Clavio Inc.</span>
      </div>

      <div class="p-3.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] space-y-1">
        <span class="text-[var(--text-muted)] uppercase text-[10px] font-bold block">Primary Billing Email</span>
        <span class="text-[var(--text-main)] font-bold">billing@clavio.io</span>
      </div>

      <div class="p-3.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] space-y-1">
        <span class="text-[var(--text-muted)] uppercase text-[10px] font-bold block">Base Currency</span>
        <span class="text-[var(--primary-text)] font-bold">USD ($)</span>
      </div>

      <div class="p-3.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] space-y-1">
        <span class="text-[var(--text-muted)] uppercase text-[10px] font-bold block">Platform Version</span>
        <span class="text-[var(--text-main)] font-bold">v2.4.0 (Static Bundle)</span>
      </div>
    </div>

    <div class="p-4 rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] text-xs text-[var(--text-muted)] space-y-1">
      <p class="font-bold text-[var(--text-main)]">Workspace Security & Persistence</p>
      <p>Data persisted locally via browser state engine. Compatible with client-side serverless static hosting.</p>
    </div>
  </div>
</div>

@endsection