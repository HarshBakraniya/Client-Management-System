<!-- App Header/Navbar Component -->
<header class="h-16 clavio-header fixed top-0 left-0 right-0 lg:left-64 z-30 px-4 sm:px-6 flex items-center justify-between gap-4">
  <div class="flex items-center gap-3 flex-1 max-w-md">
    <button id="open-mobile-sidebar" class="lg:hidden p-2 rounded-xl border border-[var(--border-color)] text-[var(--text-muted)] hover:text-[var(--text-main)] transition-colors">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" x2="21" y1="6" y2="6"/><line x1="3" x2="21" y1="12" y2="12"/><line x1="3" x2="21" y1="18" y2="18"/></svg>
    </button>

    <!-- Global Search Bar -->
    <div class="relative w-full">
      <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[var(--text-muted)]">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
      </div>
      <input id="global-search-input" type="text" placeholder="Search clients, invoices, payments..." class="w-full pl-9 pr-4 py-2 text-xs rounded-xl clavio-input placeholder-[var(--text-muted)]" />
    </div>
  </div>

  <!-- Header Right Actions -->
  <div class="flex items-center gap-2 sm:gap-3">
    <!-- Theme Toggle Switch -->
    <button data-theme-toggle class="theme-toggle-btn px-3 py-2 rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] hover:bg-[var(--primary-light)] text-xs font-bold flex items-center gap-1.5 transition-all shadow-xs shrink-0 cursor-pointer" title="Toggle Light/Dark Theme">
      <span class="theme-icon-sun hidden dark:inline-flex items-center gap-1.5 text-amber-400">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
        <span class="text-[11px] font-extrabold text-[var(--text-main)]">Light</span>
      </span>
      <span class="theme-icon-moon inline-flex dark:hidden items-center gap-1.5 text-indigo-600 dark:text-indigo-400">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600 dark:text-indigo-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        <span class="text-[11px] font-extrabold text-[var(--text-main)]">Dark</span>
      </span>
    </button>

    <!-- Quick Add Button -->
    <a href="{{ route('clients.create', ['return_url' => url()->full()]) }}" class="px-3.5 py-2 text-xs font-bold rounded-xl btn-primary flex items-center gap-1.5 shadow-md">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
      <span class="hidden sm:inline">New Client</span>
    </a>

    <!-- Return to Website Link -->
    <a href=" {{ route('home')  }} " class="p-2 sm:px-3 sm:py-2 text-xs font-bold rounded-xl btn-secondary flex items-center gap-1 text-[var(--text-muted)] hover:text-[var(--text-main)]" title="Back to Homepage">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
      <span class="hidden md:inline">Public Site</span>
    </a>

    <!-- User Avatar & Actions -->
    <div class="flex items-center gap-2.5 pl-2 border-l border-[var(--border-color)]">
      <div id="user-avatar" class="w-8 h-8 rounded-full bg-gradient-to-tr from-cyan-500 to-teal-400 text-slate-950 font-black text-xs flex items-center justify-center">
        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
      </div>
      <div class="hidden xl:block">
        <p id="user-name-display" class="text-xs font-bold leading-none text-[var(--text-main)]">{{ auth()->user()->name }}</p>
        <p id="user-company-display" class="text-[10px] text-[var(--text-muted)] mt-0.5">{{ auth()->user()->company_name ?? 'Admin Account' }}</p>
      </div>
      <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button id="nav-sign-out-btn" class="p-2 rounded-xl text-[var(--text-muted)] hover:text-rose-500 hover:bg-rose-500/10 transition-colors ml-1 flex items-center gap-1.5 text-xs font-bold" title="Sign Out of Workspace">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
        <span class="hidden lg:inline">Sign Out</span>
      </button>
      </form>
    </div>
  </div>
</header>
