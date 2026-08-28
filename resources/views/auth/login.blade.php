<!doctype html>
<html lang="en" class="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Clavio — Sign In</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="bg-[var(--bg-main)] text-[var(--text-body)] antialiased min-h-screen flex flex-col justify-between selection:bg-[var(--primary)] selection:text-slate-950">
    <!-- Public Header / Navigation Bar (Logo + Theme Toggle only, No Nav Links) -->
    <header class="clavio-header sticky top-0 z-50 px-4 sm:px-8 h-20 flex items-center justify-between border-b border-[var(--border-color)]">
      <!-- Brand Logo -->
      <a href="{{ route('home') }}" class="flex items-center gap-3 group">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-500 via-teal-400 to-emerald-400 p-0.5 shadow-lg shadow-cyan-500/25 group-hover:scale-105 transition-transform shrink-0">
          <div class="w-full h-full bg-[var(--bg-card)] rounded-[10px] flex items-center justify-center">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M19 6.5A9 9 0 1 0 19 17.5" stroke="url(#c-login-outer)" stroke-width="3" stroke-linecap="round"/>
              <path d="M15 9.5A4.5 4.5 0 1 0 15 14.5" stroke="#22d3ee" stroke-width="2.5" stroke-linecap="round"/>
              <defs>
                <linearGradient id="c-login-outer" x1="4" y1="3" x2="20" y2="21" gradientUnits="userSpaceOnUse">
                  <stop stop-color="#22d3ee"/>
                  <stop offset="0.5" stop-color="#2dd4bf"/>
                  <stop offset="1" stop-color="#10b981"/>
                </linearGradient>
              </defs>
            </svg>
          </div>
        </div>
        <div>
          <span class="font-black text-xl tracking-tight text-[var(--text-main)] block leading-none">Clavio</span>
          <span class="text-[10px] font-extrabold text-[var(--primary-text)] uppercase tracking-widest block mt-0.5">Client Management Platform</span>
        </div>
      </a>

      <!-- Header Action: Theme Toggle Switch -->
      <div class="flex items-center gap-3">
        <button id="theme-toggle-auth-btn" data-theme-toggle class="theme-toggle-btn px-3 py-2 rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] hover:bg-[var(--primary-light)] text-xs font-bold flex items-center gap-1.5 transition-all shadow-xs shrink-0 cursor-pointer" title="Toggle Light/Dark Theme">
          <span class="theme-icon-sun hidden dark:inline-flex items-center gap-1.5 text-amber-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
            <span class="text-[11px] font-extrabold text-[var(--text-main)]">Light</span>
          </span>
          <span class="theme-icon-moon inline-flex dark:hidden items-center gap-1.5 text-indigo-600 dark:text-indigo-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600 dark:text-indigo-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            <span class="text-[11px] font-extrabold text-[var(--text-main)]">Dark</span>
          </span>
        </button>
      </div>
    </header>

    <!-- Main Auth Form Container -->
    <main class="flex-1 flex items-center justify-center px-4 py-12">
      <div class="max-w-md w-full clavio-card p-6 sm:p-8 space-y-6 shadow-2xl relative overflow-hidden">
        <!-- Accent Top Bar -->
        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-cyan-400 via-teal-400 to-indigo-500"></div>

        <!-- Title / Header -->
        <div class="space-y-2 text-center">
          <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[var(--primary-light)] text-[var(--primary-text)] font-mono text-[11px] font-bold">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            Business Owner Sign In
          </div>
          <h1 class="text-2xl font-black text-[var(--text-main)] tracking-tight">Sign In to Clavio</h1>
          <p class="text-xs text-[var(--text-muted)]">Access your dedicated client directory, invoices, and payments.</p>
        </div>

        <!-- Alert Error Container -->
        <div id="auth-error-alert" class="hidden p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-500 dark:text-rose-400 text-xs font-semibold flex items-start gap-2.5">
           @if ($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
          <span id="auth-error-text">Invalid login credentials.</span>
        </div>

        <!-- Login Form -->
        <form action="{{ route('login.store') }}" method="POST" id="login-form" class="space-y-4">
          @csrf
          <div class="space-y-1.5">
            <label for="login-email" class="text-xs font-bold text-[var(--text-main)] block">Email Address</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[var(--text-muted)]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
              </div>
              <input id="login-email" name="email" type="email" required  value="{{ old('email') }}" placeholder="owner@company.com" class="w-full pl-9 pr-4 py-2.5 text-xs rounded-xl clavio-input placeholder-[var(--text-muted)] font-medium" />
            </div>
          </div>

          <div class="space-y-1.5">
            <div class="flex items-center justify-between">
              <label for="login-password" class="text-xs font-bold text-[var(--text-main)] block">Password</label>
            </div>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[var(--text-muted)]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              </div>
              <input id="login-password" name="password" type="password" required placeholder="••••••••" class="w-full pl-9 pr-4 py-2.5 text-xs rounded-xl clavio-input placeholder-[var(--text-muted)] font-medium" />
            </div>
          </div>

          <button type="submit" class="w-full py-3 text-xs font-black rounded-xl btn-primary flex items-center justify-center gap-2 shadow-lg shadow-cyan-500/15">
            <span>Sign In</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </button>
        </form>

        <!-- Quick Demo Login Box -->
        <div class="p-3.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-color)] text-xs space-y-2">
          <div class="flex items-center justify-between">
            <span class="font-extrabold text-[var(--text-main)]">Demo Business Account:</span>
            <button id="fill-demo-btn" type="button" class="text-[11px] font-bold text-[var(--primary-text)] hover:underline">
              Auto-fill Credentials
            </button>
          </div>
          <p class="text-[11px] text-[var(--text-muted)] font-mono">
            demo@clavio.io &bull; password123
          </p>
        </div>

        <!-- Registration Link -->
        <div class="text-center pt-2 border-t border-[var(--border-color)] text-xs text-[var(--text-muted)]">
          New to Clavio?
          <a href="{{ route('register') }}" class="font-extrabold text-[var(--primary-text)] hover:underline ml-1">Create an account</a>
        </div>
      </div>
    </main>

    <!-- Footer -->
    <footer class="py-6 px-4 border-t border-[var(--border-color)] bg-[var(--bg-sidebar)] text-center text-xs text-[var(--text-muted)]">
      © 2026 Clavio Inc. Multi-Tenant Client Portal.
    </footer>

    <script>
        const fillDemoBtn = document.getElementById('fill-demo-btn');
        if (fillDemoBtn) {
        fillDemoBtn.addEventListener('click', () => {
            const emailInput = document.getElementById('login-email');
            const passInput = document.getElementById('login-password');
            if (emailInput) emailInput.value = 'demo@clavio.io';
            if (passInput) passInput.value = 'password123';
        });
        }
    </script>

  </body>
</html>
