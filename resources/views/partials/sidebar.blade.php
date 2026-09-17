<!-- App Sidebar Component -->
<aside id="sidebar" class="w-64 clavio-sidebar fixed inset-y-0 left-0 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col justify-between p-4">
  <div class="space-y-6">
    <!-- Logo & Brand Header -->
    <div class="flex items-center justify-between px-2 pt-2">
      <a href="{{ route('home') }}" class="flex items-center gap-3 group">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-cyan-500 via-teal-400 to-emerald-400 p-0.5 shadow-lg shadow-cyan-500/25 group-hover:scale-105 transition-transform shrink-0">
          <div class="w-full h-full bg-[var(--bg-card)] rounded-[10px] flex items-center justify-center">
            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M19 6.5A9 9 0 1 0 19 17.5" stroke="url(#c-side-outer)" stroke-width="3" stroke-linecap="round"/>
              <path d="M15 9.5A4.5 4.5 0 1 0 15 14.5" stroke="#22d3ee" stroke-width="2.5" stroke-linecap="round"/>
              <defs>
                <linearGradient id="c-side-outer" x1="4" y1="3" x2="20" y2="21" gradientUnits="userSpaceOnUse">
                  <stop stop-color="#22d3ee"/>
                  <stop offset="0.5" stop-color="#2dd4bf"/>
                  <stop offset="1" stop-color="#10b981"/>
                </linearGradient>
              </defs>
            </svg>
          </div>
        </div>
        <div>
          <h1 class="font-black text-lg tracking-tight text-[var(--text-main)] leading-tight">Clavio</h1>
          <span class="text-[10px] font-bold text-[var(--primary-text)] uppercase tracking-widest block">Client Platform</span>
        </div>
      </a>
      <button id="close-mobile-sidebar" class="lg:hidden p-1 rounded-lg text-[var(--text-muted)] hover:text-[var(--text-main)]">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
      </button>
    </div>

 <!-- Navigation Links -->
    <nav class="space-y-1 pt-2">
      <a href="{{ route('dashboard') }}"
        class="nav-item w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs transition-all text-left border
        {{ request()->routeIs('dashboard')
            ? 'bg-cyan-500/10 border-cyan-500/30 text-cyan-400 font-bold shadow-sm'
            : 'border-transparent text-[var(--text-muted)] font-semibold hover:text-[var(--text-main)] hover:bg-[var(--primary-light)]' }}">
        <span class="{{ request()->routeIs('dashboard') ? 'text-cyan-400' : '' }} shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
        </span>
        <span>Dashboard</span>
      </a>

      <a href="{{ route('clients.index') }}"
        class="nav-item w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs transition-all text-left border
        {{ request()->routeIs('clients.*')
            ? 'bg-cyan-500/10 border-cyan-500/30 text-cyan-400 font-bold shadow-sm'
            : 'border-transparent text-[var(--text-muted)] font-semibold hover:text-[var(--text-main)] hover:bg-[var(--primary-light)]' }}">
        <span class="{{ request()->routeIs('clients.*') ? 'text-cyan-400' : '' }} shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </span>
        <span>Clients Directory</span>
      </a>

      <a href="{{ route('projects.index') }}"
        class="nav-item w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs transition-all text-left border
        {{ request()->routeIs('projects.*')
            ? 'bg-cyan-500/10 border-cyan-500/30 text-cyan-400 font-bold shadow-sm'
            : 'border-transparent text-[var(--text-muted)] font-semibold hover:text-[var(--text-main)] hover:bg-[var(--primary-light)]' }}">
        <span class="{{ request()->routeIs('projects.*') ? 'text-cyan-400' : '' }} shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
        </span>
        <span>Projects</span>
      </a>

      <a href="{{ route('invoices.index') }}"
        class="nav-item w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs transition-all text-left border
        {{ request()->routeIs('invoices.*')
            ? 'bg-cyan-500/10 border-cyan-500/30 text-cyan-400 font-bold shadow-sm'
            : 'border-transparent text-[var(--text-muted)] font-semibold hover:text-[var(--text-main)] hover:bg-[var(--primary-light)]' }}">
        <span class="{{ request()->routeIs('invoices.*') ? 'text-cyan-400' : '' }} shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="M12 18v-6"/><path d="m9 15 3 3 3-3"/></svg>
        </span>
        <span>Invoices Ledger</span>
      </a>

      <a href="{{ route('payments.index') }}"
        class="nav-item w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs transition-all text-left border
        {{ request()->routeIs('payments.*')
            ? 'bg-cyan-500/10 border-cyan-500/30 text-cyan-400 font-bold shadow-sm'
            : 'border-transparent text-[var(--text-muted)] font-semibold hover:text-[var(--text-main)] hover:bg-[var(--primary-light)]' }}">
        <span class="{{ request()->routeIs('payments.*') ? 'text-cyan-400' : '' }} shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
        </span>
        <span>Payments</span>
      </a>

      <a href="{{ route('files.index') }}"
        class="nav-item w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs transition-all text-left border
        {{ request()->routeIs('files.*')
            ? 'bg-cyan-500/10 border-cyan-500/30 text-cyan-400 font-bold shadow-sm'
            : 'border-transparent text-[var(--text-muted)] font-semibold hover:text-[var(--text-main)] hover:bg-[var(--primary-light)]' }}">
        <span class="{{ request()->routeIs('files.*') ? 'text-cyan-400' : '' }} shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L8.6 3.3A2 2 0 0 0 6.9 2.5H4a2 2 0 0 0-2 2v13.5a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
        </span>
        <span>Files & Documents</span>
      </a>

    </nav>
  </div>

  <!-- Sidebar Bottom Footer -->
  <div class="pt-4 border-t border-[var(--border-color)] space-y-1">
    <a href="{{ route('subscription.show') }}"
        class="nav-item w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs transition-all text-left border
        {{ request()->routeIs('subscription.*') ? 'bg-cyan-500/10 border-cyan-500/30 text-cyan-400 font-bold shadow-sm' : 'border-transparent text-[var(--text-muted)] font-semibold hover:text-[var(--text-main)] hover:bg-[var(--primary-light)]' }}">
        <span class="{{ request()->routeIs('subscription.*') ? 'text-cyan-400' : '' }} shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m12 15 8.5-8.5a2.12 2.12 0 0 0-3-3L9 12v3h3z"/><path d="M16 5l3 3"/><path d="M9 12v3h3"/><path d="M3 21h18"/></svg>
        </span>
        <span>Upgrade Plan</span>
       <span class="ml-auto px-1.5 py-0.5 rounded-full bg-amber-500/20 text-amber-400 text-[9px] font-black uppercase">
           {{ auth()->user()->plan }}{{ auth()->user()->billing_cycle ? ' · '.substr(auth()->user()->billing_cycle, 0, 2) : '' }}
       </span>
    </a>
    <a href="{{ route('support.index') }}"
        class="nav-item w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs transition-all text-left border
        {{ request()->routeIs('support.*') ? 'bg-cyan-500/10 border-cyan-500/30 text-cyan-400 font-bold shadow-sm' : 'border-transparent text-[var(--text-muted)] font-semibold hover:text-[var(--text-main)] hover:bg-[var(--primary-light)]' }}">
        <span class="{{ request()->routeIs('support.*') ? 'text-cyan-400' : '' }} shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>
        </span>
        <span>Help & Support</span>
    </a>
    <a href="{{ route('settings') }}"
      class="nav-item w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs transition-all text-left border
      {{ request()->routeIs('settings')
          ? 'bg-cyan-500/10 border-cyan-500/30 text-cyan-400 font-bold shadow-sm'
          : 'border-transparent text-[var(--text-muted)] font-semibold hover:text-[var(--text-main)] hover:bg-[var(--primary-light)]' }}">
      <span class="{{ request()->routeIs('settings') ? 'text-cyan-400' : '' }} shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.38a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
      </span>
      <span>Settings</span>
    </a>
    <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button id="sidebar-sign-out-btn" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-rose-500/80 hover:text-rose-500 hover:bg-rose-500/10 transition-all text-left">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
      <span>Sign Out</span>
    </button>
    </form>
  </div>
</aside>
