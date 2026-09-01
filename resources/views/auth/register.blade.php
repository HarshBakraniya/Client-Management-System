<!doctype html>
<html lang="en" class="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Clavio — Business Owner Sign Up</title>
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
              <path d="M19 6.5A9 9 0 1 0 19 17.5" stroke="url(#c-reg-outer)" stroke-width="3" stroke-linecap="round"/>
              <path d="M15 9.5A4.5 4.5 0 1 0 15 14.5" stroke="#22d3ee" stroke-width="2.5" stroke-linecap="round"/>
              <defs>
                <linearGradient id="c-reg-outer" x1="4" y1="3" x2="20" y2="21" gradientUnits="userSpaceOnUse">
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

    <!-- Main Registration Form Container -->
    <main class="flex-1 flex items-center justify-center px-4 py-12">
      <div class="max-w-lg w-full clavio-card p-6 sm:p-8 space-y-6 shadow-2xl relative overflow-hidden">
        <!-- Accent Top Bar -->
        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-cyan-400 via-teal-400 to-indigo-500"></div>

        <!-- Title / Header -->
        <div class="space-y-2 text-center">
          <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[var(--primary-light)] text-[var(--primary-text)] font-mono text-[11px] font-bold">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6"/><path d="M16 11h6"/></svg>
            Business Owner Sign Up
          </div>
          <h1 class="text-2xl font-black text-[var(--text-main)] tracking-tight">Create Business Account</h1>
          <p class="text-xs text-[var(--text-muted)]">Set up your dedicated client portal & invoicing workspace.</p>
        </div>

        <!-- Alert Error Container -->
        @if ($errors->any())
            <div class="mb-4 px-4 py-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-600 dark:text-rose-400 text-xs font-bold">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Registration Form -->
        <form action="{{ route('register.store') }}" method="POST" id="register-form" class="space-y-4">
            @csrf

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Full Name -->
            <div class="space-y-1.5">
              <label for="reg-name" class="text-xs font-bold text-[var(--text-main)] block">Your Name</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[var(--text-muted)]">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <input id="reg-name" name="name" type="text" required value="{{ old('name') }}" placeholder="Alexander Wright" class="w-full pl-9 pr-4 py-2.5 text-xs rounded-xl clavio-input placeholder-[var(--text-muted)] font-medium" />
              </div>
            </div>

            <!-- Business / Company Name -->
            <div class="space-y-1.5">
              <label for="reg-company" class="text-xs font-bold text-[var(--text-main)] block">Business / Company Name</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[var(--text-muted)]">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/></svg>
                </div>
                <input id="reg-company" name="company_name" type="text" required value="{{ old('company_name') }}" placeholder="Aether Digital Agency" class="w-full pl-9 pr-4 py-2.5 text-xs rounded-xl clavio-input placeholder-[var(--text-muted)] font-medium" />
              </div>
            </div>
          </div>

          <!-- Email -->
          <div class="space-y-1.5">
            <label for="reg-email" class="text-xs font-bold text-[var(--text-main)] block">Business Email</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[var(--text-muted)]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
              </div>
              <input id="reg-email" name="email" type="email" required value="{{ old('email') }}" placeholder="alexander@aetherdigital.com" class="w-full pl-9 pr-4 py-2.5 text-xs rounded-xl clavio-input placeholder-[var(--text-muted)] font-medium" />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Password -->
            <div class="space-y-1.5">
              <label for="reg-password" class="text-xs font-bold text-[var(--text-main)] block">Password</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[var(--text-muted)]">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <input id="reg-password" name="password" type="password" required minlength="6" placeholder="At least 8 chars" class="w-full pl-9 pr-4 py-2.5 text-xs rounded-xl clavio-input placeholder-[var(--text-muted)] font-medium" />
              </div>
            </div>

            <!-- Confirm Password -->
            <div class="space-y-1.5">
              <label for="reg-confirm-password" class="text-xs font-bold text-[var(--text-main)] block">Confirm Password</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[var(--text-muted)]">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
                </div>
                <input id="reg-confirm-password" name="password_confirmation" type="password" required minlength="6" placeholder="Repeat password" class="w-full pl-9 pr-4 py-2.5 text-xs rounded-xl clavio-input placeholder-[var(--text-muted)] font-medium" />
              </div>
            </div>
          </div>

          <button type="submit" class="w-full py-3 text-xs font-black rounded-xl btn-primary flex items-center justify-center gap-2 shadow-lg shadow-cyan-500/15">
            <span>Create Account</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </button>
        </form>

        <!-- Login Link -->
        <div class="text-center pt-2 border-t border-[var(--border-color)] text-xs text-[var(--text-muted)]">
          Already have an account?
          <a href="{{ route('login') }}" class="font-extrabold text-[var(--primary-text)] hover:underline ml-1">Sign in</a>
        </div>
      </div>
    </main>

    <!-- Footer -->
    <footer class="py-6 px-4 border-t border-[var(--border-color)] bg-[var(--bg-sidebar)] text-center text-xs text-[var(--text-muted)]">
      © 2026 Clavio Inc. Multi-Tenant Client Portal.
    </footer>

    <script type="module" src="/js/auth-page.js"></script>
  </body>
</html>
