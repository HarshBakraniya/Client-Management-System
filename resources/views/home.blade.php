<!doctype html>
<html lang="en" class="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Clavio — Modern Client Portal & Invoice SaaS Platform</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-96x96.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#070d1e">
    <script>
        (function () {
                const theme = localStorage.getItem('theme') || 'dark';
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="bg-[var(--bg-main)] text-[var(--text-body)] antialiased min-h-screen flex flex-col selection:bg-[var(--primary)] selection:text-slate-950">
    
    <!-- Floating Glassmorphic Header / Navigation Bar -->
    <header class="fixed top-4 left-1/2 -translate-x-1/2 z-50 max-w-7xl w-[calc(100%-1rem)] sm:w-[calc(100%-2rem)] transition-all">
      <div class="backdrop-blur-xl bg-[var(--bg-card)]/90 border border-[var(--border-color)] rounded-2xl shadow-xl shadow-cyan-500/5 px-3 sm:px-6 h-16 sm:h-20 flex items-center justify-between gap-2">
        <!-- Brand Logo -->
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group shrink-0">
          <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-tr from-cyan-500 via-teal-400 to-emerald-400 p-0.5 shadow-lg shadow-cyan-500/25 group-hover:scale-105 transition-transform shrink-0">
            <div class="w-full h-full bg-[var(--bg-card)] rounded-[10px] flex items-center justify-center">
              <svg class="w-4.5 h-4.5 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19 6.5A9 9 0 1 0 19 17.5" stroke="url(#c-logo-outer)" stroke-width="3" stroke-linecap="round"/>
                <path d="M15 9.5A4.5 4.5 0 1 0 15 14.5" stroke="#22d3ee" stroke-width="2.5" stroke-linecap="round"/>
                <defs>
                  <linearGradient id="c-logo-outer" x1="4" y1="3" x2="20" y2="21" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#22d3ee"/>
                    <stop offset="0.5" stop-color="#2dd4bf"/>
                    <stop offset="1" stop-color="#10b981"/>
                  </linearGradient>
                </defs>
              </svg>
            </div>
          </div>
          <div>
            <span class="font-black text-lg sm:text-xl tracking-tight text-[var(--text-main)] block leading-none">Clavio</span>
            <span class="text-[9px] sm:text-[10px] font-extrabold text-[var(--primary-text)] uppercase tracking-widest block mt-0.5">Client Management Platform</span>
          </div>
        </a>

        <!-- Center Navigation Bar (Visible Front Screen Options) -->
        <nav class="hidden md:flex items-center gap-0.5 lg:gap-1 text-[11px] lg:text-xs font-bold text-[var(--text-muted)] bg-[var(--bg-main)]/70 p-1 lg:p-1.5 rounded-full border border-[var(--border-color)]">
          <a href="#about" class="px-2.5 lg:px-3.5 py-1.5 rounded-full hover:text-[var(--text-main)] hover:bg-[var(--primary-light)] transition-all">About</a>
          <a href="#features" class="px-2.5 lg:px-3.5 py-1.5 rounded-full hover:text-[var(--text-main)] hover:bg-[var(--primary-light)] transition-all">Features</a>
          <a href="#why-clavio" class="px-2.5 lg:px-3.5 py-1.5 rounded-full hover:text-[var(--text-main)] hover:bg-[var(--primary-light)] transition-all">Why Clavio</a>
          <a href="#pricing" class="px-2.5 lg:px-3.5 py-1.5 rounded-full hover:text-[var(--text-main)] hover:bg-[var(--primary-light)] transition-all">Pricing</a>
          <a href="#testimonials" class="px-2.5 lg:px-3.5 py-1.5 rounded-full hover:text-[var(--text-main)] hover:bg-[var(--primary-light)] transition-all">Testimonials</a>
          <a href="#faq" class="px-2.5 lg:px-3.5 py-1.5 rounded-full hover:text-[var(--text-main)] hover:bg-[var(--primary-light)] transition-all">FAQ</a>
          <a href="#contact" class="px-2.5 lg:px-3.5 py-1.5 rounded-full hover:text-[var(--text-main)] hover:bg-[var(--primary-light)] transition-all">Contact</a>
        </nav>

        <!-- Header Right Actions -->
        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
          <!-- Premium Theme Toggle Pill Switch -->
          <button data-theme-toggle class="theme-toggle-btn px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl border border-[var(--border-color)] bg-[var(--bg-card)] hover:bg-[var(--primary-light)] text-xs font-bold flex items-center gap-1.5 transition-all shadow-xs shrink-0 cursor-pointer" title="Toggle Light/Dark Theme">
            <span class="theme-icon-sun hidden dark:inline-flex items-center gap-1.5 text-amber-400">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2v2"/><path d="M12 20v2"/>
                <path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/>
                <path d="M2 12h2"/><path d="M20 12h2"/>
                <path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
              </svg>
              <span class="text-[11px] font-extrabold text-[var(--text-main)] hidden lg:inline">Light</span>
            </span>
            <span class="theme-icon-moon inline-flex dark:hidden items-center gap-1.5 text-indigo-600 dark:text-indigo-400">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600 dark:text-indigo-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
              </svg>
              <span class="text-[11px] font-extrabold text-[var(--text-main)] hidden lg:inline">Dark</span>
            </span>
          </button>

          <a href="{{ route('login') }}" class="hidden sm:inline-flex px-2.5 sm:px-3 py-2 text-xs font-extrabold text-[var(--text-muted)] hover:text-[var(--primary-text)] transition-colors">
            Login
          </a>

          <a href="{{ route('register') }}" class="hidden sm:inline-flex px-2.5 sm:px-3 py-2 text-xs font-extrabold rounded-xl border border-[var(--border-color)] text-[var(--text-main)] hover:bg-[var(--primary-light)] transition-colors">
            Register
          </a>

          <a href="{{  auth()->check() && auth()->user()->role === 'superadmin' ? route('superadmin.dashboard') : route('dashboard') }}" class="px-3 sm:px-4 py-2 sm:py-2.5 text-xs font-black rounded-xl btn-primary flex items-center gap-1.5 sm:gap-2 shadow-lg shadow-cyan-500/15 hover:shadow-cyan-500/25 transition-all">
            <span>Dashboard</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </a>

          <!-- Mobile Drawer Toggle (Only for small screens < md) -->
          <button id="mobile-menu-toggle-btn" class="md:hidden p-2 rounded-xl border border-[var(--border-color)] text-[var(--text-main)] hover:bg-[var(--primary-light)]">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
          </button>
        </div>
      </div>

      <!-- Mobile Drawer Menu (Mobile only < md) -->
      <div id="mobile-menu-drawer" class="hidden md:hidden mt-2 bg-[var(--bg-card)]/95 backdrop-blur-xl border border-[var(--border-color)] rounded-2xl p-5 space-y-3 font-bold text-xs text-[var(--text-muted)] shadow-2xl transition-all">
        <a href="#about" class="block py-2 hover:text-[var(--primary-text)]">About Clavio</a>
        <a href="#features" class="block py-2 hover:text-[var(--primary-text)]">Platform Features</a>
        <a href="#why-clavio" class="block py-2 hover:text-[var(--primary-text)]">Why Clavio</a>
        <a href="#pricing" class="block py-2 hover:text-[var(--primary-text)]">Pricing Plans</a>
        <a href="#testimonials" class="block py-2 hover:text-[var(--primary-text)]">Testimonials</a>
        <a href="#faq" class="block py-2 hover:text-[var(--primary-text)]">FAQ</a>
        <a href="#contact" class="block py-2 hover:text-[var(--primary-text)]">Contact Support</a>
        <div class="pt-3 border-t border-[var(--border-color)] flex items-center gap-3">
          <a href="{{ route('login') }}" class="flex-1 py-2 text-center rounded-xl border border-[var(--border-color)] text-[var(--text-main)] font-bold">Login</a>
          <a href="{{ route('register') }}" class="flex-1 py-2 text-center rounded-xl btn-primary font-bold">Register</a>
        </div>
      </div>
    </header>

    <!-- Main Landing Page Content -->
    <main class="flex-1 pt-16 sm:pt-20">
      
      <!-- HERO SECTION -->
      <section class="relative py-20 px-4 sm:px-8 max-w-6xl mx-auto text-center space-y-8 overflow-hidden">
        <!-- Ambient Glow Elements -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-cyan-500/10 dark:bg-cyan-500/15 rounded-full blur-3xl -z-10 pointer-events-none"></div>

        <!-- Release Tag Pill -->
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[var(--primary-light)] border border-[var(--primary-border)] text-[11px] font-mono font-extrabold text-[var(--primary-text)] shadow-xs animate-fade-in">
          <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
          <span>Clavio v2.5 • Multi-tenant Client Portals & Invoice Automation</span>
        </div>

        <!-- Main SaaS Title -->
        <h1 class="text-4xl sm:text-6xl font-black text-[var(--text-main)] tracking-tight max-w-4xl mx-auto leading-[1.15]">
          The Central Hub for <span class="bg-gradient-to-r from-cyan-400 via-teal-400 to-emerald-400 bg-clip-text text-transparent">Client Portals, Projects & Automated Invoicing</span>
        </h1>

        <!-- Subtitle -->
        <p class="text-base sm:text-xl text-[var(--text-muted)] max-w-2xl mx-auto leading-relaxed">
          Effortlessly manage client accounts, track ongoing project deliverables, issue itemized invoices, and share contracts — all in one high-performance, isolated workspace.
        </p>

        <!-- CTA Action Cluster -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
          <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-8 py-3.5 text-sm font-black rounded-xl btn-primary shadow-xl shadow-cyan-500/20 flex items-center justify-center gap-2 hover:scale-[1.02] transition-all">
            <span>Launch Workspace</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </a>
          <a href="#interactive-demo" class="w-full sm:w-auto px-8 py-3.5 text-sm font-bold rounded-xl btn-secondary flex items-center justify-center gap-2 hover:bg-[var(--primary-light)] transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-cyan-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="5 3 19 12 5 21 5 3"/></svg>
            <span>Interactive Demo</span>
          </a>
        </div>

        <!-- Micro Trust Signals -->
        <div class="flex flex-wrap items-center justify-center gap-6 pt-2 text-xs font-extrabold text-[var(--text-muted)]">
          <div class="flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <span>100% Client-Side Data Isolation</span>
          </div>
          <div class="flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <span>Instant Zero-Setup Workspace</span>
          </div>
          <div class="flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <span>4.9/5 Rating by 1,200+ Agencies</span>
          </div>
        </div>

        <!-- INTERACTIVE SAAS APP SHOWCASE FRAME -->
        <div id="interactive-demo" class="pt-10 max-w-5xl mx-auto text-left">
          <div class="clavio-card rounded-2xl shadow-2xl border border-[var(--border-color)] overflow-hidden bg-[var(--bg-card)]">
            <!-- Browser Header Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between p-3.5 sm:px-6 bg-[var(--bg-sidebar)] border-b border-[var(--border-color)] gap-3">
              <div class="flex items-center gap-3">
                <div class="flex items-center gap-1.5">
                  <span class="w-3 h-3 rounded-full bg-rose-500/80"></span>
                  <span class="w-3 h-3 rounded-full bg-amber-500/80"></span>
                  <span class="w-3 h-3 rounded-full bg-emerald-500/80"></span>
                </div>
                <div class="px-3 py-1 rounded-md bg-[var(--bg-main)] border border-[var(--border-color)] text-[11px] font-mono font-bold text-[var(--text-muted)] flex items-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                  <span>app.clavio.io/workspace/dashboard</span>
                </div>
              </div>

              <!-- Live Interactive Demo Tab Switcher -->
              <div class="flex items-center gap-1 bg-[var(--bg-main)] p-1 rounded-xl border border-[var(--border-color)] text-xs font-bold">
                <button id="demo-tab-btn-dash" onclick="switchDemoTab('dash')" class="px-3 py-1.5 rounded-lg bg-[var(--primary)] text-slate-950 font-black shadow-xs transition-all">
                  📊 Overview
                </button>
                <button id="demo-tab-btn-proj" onclick="switchDemoTab('proj')" class="px-3 py-1.5 rounded-lg text-[var(--text-muted)] hover:text-[var(--text-main)] transition-all">
                  🚀 Projects
                </button>
                <button id="demo-tab-btn-inv" onclick="switchDemoTab('inv')" class="px-3 py-1.5 rounded-lg text-[var(--text-muted)] hover:text-[var(--text-main)] transition-all">
                  🧾 Invoices
                </button>
                <button id="demo-tab-btn-vault" onclick="switchDemoTab('vault')" class="px-3 py-1.5 rounded-lg text-[var(--text-muted)] hover:text-[var(--text-main)] transition-all">
                  📁 Vault
                </button>
              </div>
            </div>

            <!-- Showcase Content Area -->
            <div class="p-5 sm:p-7 min-h-[340px] flex flex-col justify-center bg-[var(--bg-main)]">
              <!-- Tab 1: Overview Dashboard -->
              <div id="demo-content-dash" class="space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                  <div class="p-4 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] space-y-1">
                    <span class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider block">Active Clients</span>
                    <span class="text-2xl font-black text-[var(--text-main)] font-mono">24</span>
                    <p class="text-[10px] text-emerald-500 font-bold">↑ +3 this month</p>
                  </div>
                  <div class="p-4 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] space-y-1">
                    <span class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider block">Invoices Issued</span>
                    <span class="text-2xl font-black text-[var(--text-main)] font-mono">18</span>
                    <p class="text-[10px] text-[var(--text-muted)] font-bold">14 Paid • 4 Pending</p>
                  </div>
                  <div class="p-4 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] space-y-1">
                    <span class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider block">Recorded Revenue</span>
                    <span class="text-2xl font-black text-emerald-500 font-mono">$42,850.00</span>
                    <p class="text-[10px] text-emerald-500 font-bold">100% Collected</p>
                  </div>
                  <div class="p-4 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] space-y-1">
                    <span class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider block">Shared Documents</span>
                    <span class="text-2xl font-black text-[var(--primary-text)] font-mono">36</span>
                    <p class="text-[10px] text-[var(--text-muted)] font-bold">Contracts & Deliverables</p>
                  </div>
                </div>

                <!-- Recent Activity Mockup -->
                <div class="p-4 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] space-y-3">
                  <div class="flex items-center justify-between text-xs font-bold text-[var(--text-muted)] pb-2 border-b border-[var(--border-color)]">
                    <span>Recent Client Billing Activity</span>
                    <span class="text-[10px] font-mono text-[var(--primary-text)]">AUTOMATED LOG</span>
                  </div>
                  <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between p-2 rounded-lg bg-[var(--bg-main)]">
                      <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span class="font-extrabold text-[var(--text-main)]">Acme Corp</span>
                        <span class="text-[11px] text-[var(--text-muted)]">INV-2026-001 • Q3 Retainer</span>
                      </div>
                      <span class="font-mono font-bold text-emerald-500">$5,000.00 (Paid)</span>
                    </div>
                    <div class="flex items-center justify-between p-2 rounded-lg bg-[var(--bg-main)]">
                      <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        <span class="font-extrabold text-[var(--text-main)]">Vance Cloud Labs</span>
                        <span class="text-[11px] text-[var(--text-muted)]">INV-2026-004 • AWS Migration</span>
                      </div>
                      <span class="font-mono font-bold text-amber-500">$12,500.00 (Sent)</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Tab 2: Projects Module -->
              <div id="demo-content-proj" class="hidden space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-[var(--border-color)]">
                  <div>
                    <h4 class="text-sm font-black text-[var(--text-main)]">Acme Corp — Internal Engagement Projects</h4>
                    <p class="text-xs text-[var(--text-muted)]">Internal-use tracking (Hidden from client view)</p>
                  </div>
                  <span class="px-2.5 py-1 text-[10px] font-bold rounded-lg bg-[var(--primary-light)] text-[var(--primary-text)] font-mono">3 Active Projects</span>
                </div>

                <div class="space-y-3 text-xs">
                  <div class="p-3.5 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] flex items-center justify-between">
                    <div>
                      <div class="flex items-center gap-2">
                        <span class="font-extrabold text-[var(--text-main)]">Cloud Infrastructure Migration</span>
                        <span class="px-2 py-0.5 text-[9px] font-extrabold uppercase rounded-full bg-blue-500/10 text-blue-500 border border-blue-500/30">Active</span>
                      </div>
                      <p class="text-[11px] text-[var(--text-muted)] mt-0.5">Monolithic backend microservice migration to Kubernetes clusters.</p>
                    </div>
                    <span class="text-[11px] font-bold text-[var(--primary-text)] font-mono">Q3 Deliverable</span>
                  </div>

                  <div class="p-3.5 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] flex items-center justify-between">
                    <div>
                      <div class="flex items-center gap-2">
                        <span class="font-extrabold text-[var(--text-main)]">Security Compliance Hardening</span>
                        <span class="px-2 py-0.5 text-[9px] font-extrabold uppercase rounded-full bg-emerald-500/10 text-emerald-500 border border-emerald-500/30">Completed</span>
                      </div>
                      <p class="text-[11px] text-[var(--text-muted)] mt-0.5">SOC2 Type II remediation and IAM role architecture audit.</p>
                    </div>
                    <span class="text-[11px] font-bold text-emerald-500 font-mono">Signed Off</span>
                  </div>

                  <div class="p-3.5 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] flex items-center justify-between">
                    <div>
                      <div class="flex items-center gap-2">
                        <span class="font-extrabold text-[var(--text-main)]">Patient Portal SSO Integration</span>
                        <span class="px-2 py-0.5 text-[9px] font-extrabold uppercase rounded-full bg-slate-500/10 text-slate-400 border border-slate-500/30">On Hold</span>
                      </div>
                      <p class="text-[11px] text-[var(--text-muted)] mt-0.5">OAuth2 and SAML Single Sign-On integration pending client key approval.</p>
                    </div>
                    <span class="text-[11px] font-bold text-slate-400 font-mono">Pending Keys</span>
                  </div>
                </div>
              </div>

              <!-- Tab 3: Invoice Engine -->
              <div id="demo-content-inv" class="hidden space-y-4">
                <div class="p-4 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] space-y-3">
                  <div class="flex items-center justify-between border-b border-[var(--border-color)] pb-3">
                    <div>
                      <span class="text-[10px] font-extrabold text-[var(--primary-text)] font-mono uppercase">INVOICE #INV-2026-008</span>
                      <h4 class="text-sm font-black text-[var(--text-main)]">Acme Corp — Custom Advisory & Cloud Audit</h4>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold uppercase bg-amber-500/10 text-amber-500 border border-amber-500/30">SENT</span>
                  </div>

                  <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1 border-b border-[var(--border-color)]/50 font-bold text-[var(--text-muted)]">
                      <span>Service Line Item</span>
                      <span>Amount</span>
                    </div>
                    <div class="flex justify-between py-1 text-[var(--text-main)]">
                      <span>Senior Cloud Advisory & Strategy (20 hrs @ $175)</span>
                      <span class="font-mono font-bold">$3,500.00</span>
                    </div>
                    <div class="flex justify-between py-1 text-[var(--text-main)]">
                      <span>Kubernetes Cluster Deployment & CI/CD Setup</span>
                      <span class="font-mono font-bold">$2,800.00</span>
                    </div>
                  </div>

                  <div class="pt-2 border-t border-[var(--border-color)] flex justify-between items-center text-xs">
                    <span class="font-extrabold text-[var(--text-muted)]">Total Amount Due</span>
                    <span class="text-lg font-black font-mono text-[var(--primary-text)]">$6,300.00</span>
                  </div>
                </div>
              </div>

              <!-- Tab 4: Document Vault -->
              <div id="demo-content-vault" class="hidden space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-[var(--border-color)]">
                  <h4 class="text-sm font-black text-[var(--text-main)]">Client Document Vault</h4>
                  <span class="text-xs font-bold text-[var(--primary-text)]">3 Documents Stored</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                  <div class="p-3.5 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] space-y-2">
                    <div class="w-8 h-8 rounded-lg bg-red-500/10 text-red-500 flex items-center justify-center font-bold">PDF</div>
                    <p class="font-extrabold text-[var(--text-main)] truncate">Master_Services_Agreement_2026.pdf</p>
                    <span class="text-[10px] text-[var(--text-muted)] block">2.4 MB • Uploaded Aug 2026</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] space-y-2">
                    <div class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-500 flex items-center justify-center font-bold">DOC</div>
                    <p class="font-extrabold text-[var(--text-main)] truncate">Architecture_Audit_Scope.docx</p>
                    <span class="text-[10px] text-[var(--text-muted)] block">1.1 MB • Uploaded Jul 2026</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] space-y-2">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-500 flex items-center justify-center font-bold">ZIP</div>
                    <p class="font-extrabold text-[var(--text-main)] truncate">Brand_Assets_Pack.zip</p>
                    <span class="text-[10px] text-[var(--text-muted)] block">14.8 MB • Uploaded Jun 2026</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- LOGO CLOUD / SOCIAL PROOF BAR -->
      <section class="py-10 border-y border-[var(--border-color)] bg-[var(--bg-sidebar)]">
        <div class="max-w-6xl mx-auto px-4 text-center space-y-6">
          <p class="text-[11px] font-mono font-extrabold uppercase tracking-widest text-[var(--text-muted)]">
            TRUSTED BY 1,200+ FORWARD-THINKING AGENCIES, STUDIOS & CONSULTANTS
          </p>
          <div class="flex flex-wrap items-center justify-center gap-8 sm:gap-14 opacity-75 grayscale hover:grayscale-0 transition-all font-mono font-black text-sm text-[var(--text-muted)]">
            <span class="flex items-center gap-2 hover:text-[var(--text-main)]">❖ NEXUS DIGITAL</span>
            <span class="flex items-center gap-2 hover:text-[var(--text-main)]">◈ APEX STUDIO</span>
            <span class="flex items-center gap-2 hover:text-[var(--text-main)]">✦ VANCE CLOUD</span>
            <span class="flex items-center gap-2 hover:text-[var(--text-main)]">▲ HORIZON LABS</span>
            <span class="flex items-center gap-2 hover:text-[var(--text-main)]">⬢ VELOX MEDIA</span>
          </div>
        </div>
      </section>

      <!-- ABOUT & MISSION SECTION -->
      <section id="about" class="py-20 px-4 sm:px-8 max-w-5xl mx-auto space-y-12">
        <div class="text-center space-y-4 max-w-3xl mx-auto">
          <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[var(--primary-light)] text-[var(--primary-text)] font-mono text-[11px] font-bold">
            OUR PURPOSE
          </div>
          <h2 class="text-3xl sm:text-4xl font-black text-[var(--text-main)] tracking-tight">
            Built to Eliminate Spreadsheets & Enterprise Bloat
          </h2>
          <p class="text-sm sm:text-base text-[var(--text-muted)] leading-relaxed">
            Clavio replaces fragmented tools and bloated billing software with a unified, lightning-fast client portal. We empower agencies, consultants, and boutique studios to manage accounts, track ongoing projects, and collect payments seamlessly.
          </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">
          <div class="clavio-card p-6 space-y-2">
            <span class="text-3xl font-black font-mono text-[var(--primary-text)]">100%</span>
            <h3 class="text-sm font-extrabold text-[var(--text-main)]">Client-Side Isolation</h3>
            <p class="text-xs text-[var(--text-muted)]">Every business account runs in a private, segregated environment.</p>
          </div>
          <div class="clavio-card p-6 space-y-2">
            <span class="text-3xl font-black font-mono text-emerald-500">8.4 Days</span>
            <h3 class="text-sm font-extrabold text-[var(--text-main)]">Faster Invoice Payout</h3>
            <p class="text-xs text-[var(--text-muted)]">Itemized invoices and status tracking accelerate cash collections.</p>
          </div>
          <div class="clavio-card p-6 space-y-2">
            <span class="text-3xl font-black font-mono text-amber-500">0 Seconds</span>
            <h3 class="text-sm font-extrabold text-[var(--text-main)]">Backend Setup Lag</h3>
            <p class="text-xs text-[var(--text-muted)]">Instant browser initialization with zero database setup required.</p>
          </div>
        </div>
      </section>

      <!-- INTERACTIVE ROI / BILLING CALCULATOR -->
      <section id="roi-calculator" class="py-20 px-4 sm:px-8 border-t border-[var(--border-color)] bg-[var(--bg-sidebar)]">
        <div class="max-w-5xl mx-auto space-y-12">
          <div class="text-center space-y-3 max-w-2xl mx-auto">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[var(--primary-light)] text-[var(--primary-text)] font-mono text-[11px] font-bold">
              INTERACTIVE ROI CALCULATOR
            </div>
            <h2 class="text-3xl font-black text-[var(--text-main)] tracking-tight">Calculate Your Saved Admin Hours & Annual Billings</h2>
            <p class="text-sm text-[var(--text-muted)]">Adjust the sliders below to estimate time saved and revenue processed through Clavio.</p>
          </div>

          <div class="clavio-card p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center bg-[var(--bg-card)]">
            <!-- Sliders Column -->
            <div class="lg:col-span-7 space-y-6">
              <!-- Slider 1: Active Clients -->
              <div class="space-y-2">
                <div class="flex justify-between items-center text-xs font-bold">
                  <span class="text-[var(--text-main)]">Number of Active Clients</span>
                  <span id="roi-clients-val" class="font-mono text-base font-black text-[var(--primary-text)]">20 Clients</span>
                </div>
                <input type="range" id="roi-clients-slider" min="1" max="100" value="20" class="w-full h-2 rounded-lg bg-[var(--bg-main)] accent-[var(--primary)] cursor-pointer" />
              </div>

              <!-- Slider 2: Average Monthly Retainer -->
              <div class="space-y-2">
                <div class="flex justify-between items-center text-xs font-bold">
                  <span class="text-[var(--text-main)]">Avg. Monthly Retainer per Client</span>
                  <span id="roi-rate-val" class="font-mono text-base font-black text-emerald-500">$2,500 / mo</span>
                </div>
                <input type="range" id="roi-rate-slider" min="250" max="15000" step="250" value="2500" class="w-full h-2 rounded-lg bg-[var(--bg-main)] accent-emerald-500 cursor-pointer" />
              </div>
            </div>

            <!-- Results Output Box -->
            <div class="lg:col-span-5 p-6 rounded-2xl bg-[var(--bg-main)] border border-[var(--border-color)] space-y-4">
              <div>
                <span class="text-[10px] font-extrabold text-[var(--text-muted)] uppercase tracking-wider block">Est. Annual Revenue Processed</span>
                <span id="roi-annual-rev" class="text-3xl font-black font-mono text-[var(--primary-text)] block mt-0.5">$600,000.00</span>
              </div>
              <div class="grid grid-cols-2 gap-3 pt-3 border-t border-[var(--border-color)]">
                <div>
                  <span class="text-[10px] font-extrabold text-[var(--text-muted)] uppercase block">Admin Hours Saved</span>
                  <span id="roi-hours-saved" class="text-lg font-black font-mono text-emerald-500">~14 hrs / mo</span>
                </div>
                <div>
                  <span class="text-[10px] font-extrabold text-[var(--text-muted)] uppercase block">Payout Speedup</span>
                  <span id="roi-payout-speed" class="text-lg font-black font-mono text-cyan-400">+8.5 Days</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- BENTO GRID FEATURES SECTION -->
      <section id="features" class="py-20 px-4 sm:px-8 border-t border-[var(--border-color)]">
        <div class="max-w-6xl mx-auto space-y-12">
          <div class="text-center space-y-3 max-w-2xl mx-auto">
            <h2 class="text-3xl font-black text-[var(--text-main)] tracking-tight">Everything You Need To Scale Client Operations</h2>
            <p class="text-sm text-[var(--text-muted)]">A comprehensive suite built specifically for independent agencies, studios, and consultants.</p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Feature 1: Client Directory -->
            <div class="clavio-card p-6 space-y-4 hover:border-[var(--primary)] transition-all">
              <div class="w-12 h-12 rounded-xl bg-[var(--primary-light)] text-[var(--primary-text)] flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              </div>
              <h3 class="text-lg font-extrabold text-[var(--text-main)]">1. Client Directory & Profiles</h3>
              <p class="text-xs text-[var(--text-muted)] leading-relaxed">
                Centralize contact records, corporate details, status flags (Active/Archived), and internal notes in one clean directory.
              </p>
            </div>

            <!-- Feature 2: Projects Module -->
            <div class="clavio-card p-6 space-y-4 hover:border-blue-500/50 transition-all">
              <div class="w-12 h-12 rounded-xl bg-blue-500/10 text-blue-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
              </div>
              <h3 class="text-lg font-extrabold text-[var(--text-main)]">2. Internal Project Tracking</h3>
              <p class="text-xs text-[var(--text-muted)] leading-relaxed">
                Track internal client projects with titles, scope descriptions, and color-coded status badges (Active, On Hold, Completed).
              </p>
            </div>

            <!-- Feature 3: Invoicing Ledger -->
            <div class="clavio-card p-6 space-y-4 hover:border-teal-500/50 transition-all">
              <div class="w-12 h-12 rounded-xl bg-teal-500/10 text-teal-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
              </div>
              <h3 class="text-lg font-extrabold text-[var(--text-main)]">3. Itemized Invoice Builder</h3>
              <p class="text-xs text-[var(--text-muted)] leading-relaxed">
                Create professional billing statements with custom line items, automated tax rates, project tagging, and PDF print exports.
              </p>
            </div>

            <!-- Feature 4: Payment Ledger -->
            <div class="clavio-card p-6 space-y-4 hover:border-emerald-500/50 transition-all">
              <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
              </div>
              <h3 class="text-lg font-extrabold text-[var(--text-main)]">4. Payment Settlement Logs</h3>
              <p class="text-xs text-[var(--text-muted)] leading-relaxed">
                Log wire transfers, cheque settlements, or online receipts. Auto-updates invoice balances and tracks outstanding balances.
              </p>
            </div>

            <!-- Feature 5: Document Sharing -->
            <div class="clavio-card p-6 space-y-4 hover:border-amber-500/50 transition-all">
              <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L8.6 3.3A2 2 0 0 0 6.9 2.5H4a2 2 0 0 0-2 2v13.5a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
              </div>
              <h3 class="text-lg font-extrabold text-[var(--text-main)]">5. Document & Contract Vault</h3>
              <p class="text-xs text-[var(--text-muted)] leading-relaxed">
                Store client deliverables, Master Services Agreements, proposals, and design audit files in a centralized repository.
              </p>
            </div>

            <!-- Feature 6: Theme Engine -->
            <div class="clavio-card p-6 space-y-4 hover:border-indigo-500/50 transition-all">
              <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/></svg>
              </div>
              <h3 class="text-lg font-extrabold text-[var(--text-main)]">6. Persistent Light/Dark Mode</h3>
              <p class="text-xs text-[var(--text-muted)] leading-relaxed">
                Toggle seamlessly between crisp high-contrast light theme and deep navy dark mode with persisted user preferences.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- WHY CHOOSE CLAVIO SECTION -->
      <section id="why-clavio" class="py-20 px-4 sm:px-8 border-t border-[var(--border-color)] bg-[var(--bg-sidebar)]">
        <div class="max-w-6xl mx-auto space-y-12">
          <div class="text-center space-y-3 max-w-2xl mx-auto">
            <h2 class="text-3xl font-black text-[var(--text-main)] tracking-tight">Why Choose Clavio?</h2>
            <p class="text-sm text-[var(--text-muted)]">Engineered for lightning speed, data privacy, and zero administrative friction.</p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="clavio-card p-6 space-y-3">
              <div class="w-10 h-10 rounded-xl bg-[var(--primary-light)] text-[var(--primary-text)] font-black flex items-center justify-center text-sm">01</div>
              <h3 class="text-base font-extrabold text-[var(--text-main)]">Tailored for Freelancers & Agencies</h3>
              <p class="text-xs text-[var(--text-muted)] leading-relaxed">
                No complex enterprise bloat. Manage client directories, track custom retainers, and record payments directly.
              </p>
            </div>

            <div class="clavio-card p-6 space-y-3">
              <div class="w-10 h-10 rounded-xl bg-teal-500/10 text-teal-500 font-black flex items-center justify-center text-sm">02</div>
              <h3 class="text-base font-extrabold text-[var(--text-main)]">Instant Invoice Exporting</h3>
              <p class="text-xs text-[var(--text-muted)] leading-relaxed">
                Draft invoices with automatic tax computations and generate clean, client-ready PDF statements in seconds.
              </p>
            </div>

            <div class="clavio-card p-6 space-y-3">
              <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-500 font-black flex items-center justify-center text-sm">03</div>
              <h3 class="text-base font-extrabold text-[var(--text-main)]">Complete Workspace Isolation</h3>
              <p class="text-xs text-[var(--text-muted)] leading-relaxed">
                Multi-tenant workspace isolation ensures every agency owner's clients and financial state remain confidential.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- PRICING SECTION -->
      <section id="pricing" class="py-20 px-4 sm:px-8 border-t border-[var(--border-color)]">
        <div class="max-w-6xl mx-auto space-y-10">
          <div class="text-center space-y-3 max-w-2xl mx-auto">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--primary-light)] text-[var(--primary-text)] font-mono text-[11px] font-bold">
              TRANSPARENT PLANS
            </div>
            <h2 class="text-3xl font-black text-[var(--text-main)] tracking-tight">Simple, Predictable SaaS Pricing</h2>
            <p class="text-sm text-[var(--text-muted)]">Scale your client operations with zero hidden fees. Upgrade or switch at any time.</p>

            <!-- Monthly / Annual Toggle Switch -->
            <div class="pt-4 flex items-center justify-center gap-3">
              <span class="text-xs font-extrabold text-[var(--text-main)]">Monthly</span>
              <button id="pricing-billing-toggle" onclick="toggleBillingCycle()" class="w-12 h-6 rounded-full bg-[var(--primary-light)] border border-[var(--primary-border)] p-1 relative transition-colors">
                <div id="pricing-toggle-dot" class="w-4 h-4 rounded-full bg-[var(--primary)] transition-transform"></div>
              </button>
              <div class="flex items-center gap-1.5">
                <span class="text-xs font-extrabold text-[var(--text-main)]">Annual</span>
                <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-500 border border-emerald-500/30 text-[10px] font-mono font-bold">SAVE 20%</span>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
            <!-- Starter Plan -->
            <div class="clavio-card p-8 flex flex-col justify-between space-y-6 relative border border-[var(--border-color)]">
              <div class="space-y-4">
                <span class="text-xs font-black uppercase tracking-wider text-[var(--text-muted)]">Starter</span>
                <div class="flex items-baseline gap-1">
                  <span class="text-4xl font-black font-mono text-[var(--text-main)]">$0</span>
                  <span class="text-xs text-[var(--text-muted)] font-bold">/ forever</span>
                </div>
                <p class="text-xs text-[var(--text-muted)]">Essential client management & invoicing for solo freelancers.</p>

                <div class="pt-4 border-t border-[var(--border-color)] space-y-2.5 text-xs text-[var(--text-main)]">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Up to 5 Active Clients</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Itemized Invoice Builder</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Internal Projects Module</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Printable PDF Exports</span>
                  </div>
                </div>
              </div>
              
              <a href="{{ route('register') }}" class="w-full py-3 text-xs font-bold rounded-xl btn-secondary text-center block">
                Get Started Free
              </a>
            </div>

            <!-- Growth Plan (Most Popular) -->
            <div class="clavio-card p-8 flex flex-col justify-between space-y-6 relative border-2 border-[var(--primary)] shadow-xl shadow-cyan-500/15">
              <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-3 py-1 rounded-full bg-[var(--primary)] text-slate-950 font-black text-[10px] tracking-wider uppercase">
                Most Popular
              </div>

              <div class="space-y-4">
                <span class="text-xs font-black uppercase tracking-wider text-[var(--primary-text)]">Growth Agency</span>
                <div class="flex items-baseline gap-1">
                  <span id="price-growth" class="text-4xl font-black font-mono text-[var(--text-main)]">$19</span>
                  <span id="period-growth" class="text-xs text-[var(--text-muted)] font-bold">/ month</span>
                </div>
                <p class="text-xs text-[var(--text-muted)]">Full feature suite for boutique agencies & studios.</p>

                <div class="pt-4 border-t border-[var(--border-color)] space-y-2.5 text-xs text-[var(--text-main)]">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-cyan-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Unlimited Active Clients</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-cyan-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Unlimited Invoices & Receipts</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-cyan-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Internal Client Project Tags</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-cyan-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Client Document Repository</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-cyan-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Priority Support</span>
                  </div>
                </div>
              </div>
              @auth
              <a href="{{ route('subscription.show') }}" class="w-full py-3 text-xs font-black rounded-xl btn-primary text-center block shadow-md">
                Start Growth Plan
              </a>
              @else  
              <a href="{{ route('login') }}" class="w-full py-3 text-xs font-black rounded-xl btn-primary text-center block shadow-md">
                Start Growth Plan
              </a>
              @endauth
            </div>

            <!-- Agency Plan -->
            <div class="clavio-card p-8 flex flex-col justify-between space-y-6 relative border border-[var(--border-color)]">
              <div class="space-y-4">
                <span class="text-xs font-black uppercase tracking-wider text-[var(--text-muted)]">Scale Agency</span>
                <div class="flex items-baseline gap-1">
                  <span id="price-agency" class="text-4xl font-black font-mono text-[var(--text-main)]">$49</span>
                  <span id="period-agency" class="text-xs text-[var(--text-muted)] font-bold">/ month</span>
                </div>
                <p class="text-xs text-[var(--text-muted)]">Built for multi-team agencies with custom branding.</p>

                <div class="pt-4 border-t border-[var(--border-color)] space-y-2.5 text-xs text-[var(--text-main)]">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Everything in Growth</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Multi-User Seat Access</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Custom Invoice Branding</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Dedicated Success Manager</span>
                  </div>
                </div>
              </div>
              @auth
                <a href="{{ route('subscription.show') }}" class="w-full py-3 text-xs font-bold rounded-xl btn-secondary text-center block">
                Start Agency Trial
                </a>
              @else
                <a href="{{ route('login') }}" class="w-full py-3 text-xs font-bold rounded-xl btn-secondary text-center block">
                  Start Agency Trial
                </a>
              @endauth
            </div>
          </div>
        </div>
      </section>

      <!-- TESTIMONIALS SECTION -->
      <section id="testimonials" class="py-20 px-4 sm:px-8 border-t border-[var(--border-color)] bg-[var(--bg-sidebar)]">
        <div class="max-w-6xl mx-auto space-y-12">
          <div class="text-center space-y-3 max-w-2xl mx-auto">
            <h2 class="text-3xl font-black text-[var(--text-main)] tracking-tight">Loved by Agency Founders & Consultants</h2>
            <p class="text-sm text-[var(--text-muted)]">Discover how independent operators streamlined their billing and client communications.</p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="clavio-card p-6 space-y-4">
              <div class="flex items-center gap-1 text-amber-400 text-sm">
                ★★★★★
              </div>
              <p class="text-xs text-[var(--text-main)] italic leading-relaxed">
                "Clavio transformed our billing cycle overnight. Clients love receiving clean, itemized PDF invoices and our average payment collection turnaround dropped by 8 days."
              </p>
              <div class="pt-3 border-t border-[var(--border-color)] flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-cyan-500 to-teal-400 text-slate-950 font-black flex items-center justify-center text-xs">SJ</div>
                <div>
                  <p class="text-xs font-extrabold text-[var(--text-main)]">Sarah Jenkins</p>
                  <p class="text-[10px] text-[var(--text-muted)]">Founder @ CreativeSpark Studio</p>
                </div>
              </div>
            </div>

            <div class="clavio-card p-6 space-y-4">
              <div class="flex items-center gap-1 text-amber-400 text-sm">
                ★★★★★
              </div>
              <p class="text-xs text-[var(--text-main)] italic leading-relaxed">
                "The internal Projects feature gives us instant clarity on client engagements without cluttering what clients see. No fluff, just pure business utility."
              </p>
              <div class="pt-3 border-t border-[var(--border-color)] flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-emerald-500 to-teal-400 text-slate-950 font-black flex items-center justify-center text-xs">MV</div>
                <div>
                  <p class="text-xs font-extrabold text-[var(--text-main)]">Marcus Vance</p>
                  <p class="text-[10px] text-[var(--text-muted)]">Principal @ Vance Cloud Digital</p>
                </div>
              </div>
            </div>

            <div class="clavio-card p-6 space-y-4">
              <div class="flex items-center gap-1 text-amber-400 text-sm">
                ★★★★★
              </div>
              <p class="text-xs text-[var(--text-main)] italic leading-relaxed">
                "Having client accounts, projects, invoices, and contracts organized in one portal makes our consulting firm look exceptionally polished."
              </p>
              <div class="pt-3 border-t border-[var(--border-color)] flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-indigo-500 to-cyan-400 text-slate-950 font-black flex items-center justify-center text-xs">ER</div>
                <div>
                  <p class="text-xs font-extrabold text-[var(--text-main)]">Elena Rostova</p>
                  <p class="text-[10px] text-[var(--text-muted)]">Lead Partner @ Horizon Strategy</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- FAQ ACCORDION SECTION -->
      <section id="faq" class="py-20 px-4 sm:px-8 border-t border-[var(--border-color)] max-w-4xl mx-auto space-y-10">
        <div class="text-center space-y-3">
          <h2 class="text-3xl font-black text-[var(--text-main)] tracking-tight">Frequently Asked Questions</h2>
          <p class="text-sm text-[var(--text-muted)]">Everything you need to know about Clavio workspace management and security.</p>
        </div>

        <div class="space-y-3">
          <!-- FAQ Item 1 -->
          <div class="clavio-card rounded-2xl border border-[var(--border-color)] overflow-hidden">
            <button onclick="toggleFaq('faq-1')" class="w-full p-5 text-left font-extrabold text-sm text-[var(--text-main)] flex items-center justify-between gap-4 hover:bg-[var(--primary-light)] transition-colors">
              <span>How does multi-tenant data isolation work in Clavio?</span>
              <svg id="faq-chevron-faq-1" class="w-4 h-4 text-[var(--text-muted)] transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div id="faq-ans-faq-1" class="hidden p-5 pt-0 text-xs text-[var(--text-muted)] leading-relaxed border-t border-[var(--border-color)]/50">
              Each registered business owner gets a private workspace where client profiles, internal project tags, invoices, payment records, and uploaded contracts are isolated in account-specific storage.
            </div>
          </div>

          <!-- FAQ Item 2 -->
          <div class="clavio-card rounded-2xl border border-[var(--border-color)] overflow-hidden">
            <button onclick="toggleFaq('faq-2')" class="w-full p-5 text-left font-extrabold text-sm text-[var(--text-main)] flex items-center justify-between gap-4 hover:bg-[var(--primary-light)] transition-colors">
              <span>Are internal Projects visible to clients?</span>
              <svg id="faq-chevron-faq-2" class="w-4 h-4 text-[var(--text-muted)] transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div id="faq-ans-faq-2" class="hidden p-5 pt-0 text-xs text-[var(--text-muted)] leading-relaxed border-t border-[var(--border-color)]/50">
              No. Projects are internal-use only for agency administrators and staff to organize active deliverables. Clients do not see internal project notes or status updates.
            </div>
          </div>

          <!-- FAQ Item 3 -->
          <div class="clavio-card rounded-2xl border border-[var(--border-color)] overflow-hidden">
            <button onclick="toggleFaq('faq-3')" class="w-full p-5 text-left font-extrabold text-sm text-[var(--text-main)] flex items-center justify-between gap-4 hover:bg-[var(--primary-light)] transition-colors">
              <span>Can I tag invoices to specific client projects?</span>
              <svg id="faq-chevron-faq-3" class="w-4 h-4 text-[var(--text-muted)] transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div id="faq-ans-faq-3" class="hidden p-5 pt-0 text-xs text-[var(--text-muted)] leading-relaxed border-t border-[var(--border-color)]/50">
              Yes! When drafting or editing an invoice, an optional "Project" dropdown lists that client's active engagements so billing can be linked directly to specific deliverables.
            </div>
          </div>

          <!-- FAQ Item 4 -->
          <div class="clavio-card rounded-2xl border border-[var(--border-color)] overflow-hidden">
            <button onclick="toggleFaq('faq-4')" class="w-full p-5 text-left font-extrabold text-sm text-[var(--text-main)] flex items-center justify-between gap-4 hover:bg-[var(--primary-light)] transition-colors">
              <span>Can I export invoices as printable PDFs?</span>
              <svg id="faq-chevron-faq-4" class="w-4 h-4 text-[var(--text-muted)] transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div id="faq-ans-faq-4" class="hidden p-5 pt-0 text-xs text-[var(--text-muted)] leading-relaxed border-t border-[var(--border-color)]/50">
              Yes. Clavio includes built-in print and PDF generation capabilities formatted specifically for clean, professional client printouts.
            </div>
          </div>
        </div>
      </section>

      <!-- HIGH-CONVERTING CTA BANNER -->
      <section id="get-started" class="py-20 px-4 sm:px-8 border-t border-[var(--border-color)]">
        <div class="max-w-5xl mx-auto rounded-3xl bg-gradient-to-tr from-cyan-600 via-teal-600 to-emerald-600 p-8 sm:p-12 text-slate-950 text-center space-y-6 relative overflow-hidden shadow-2xl">
          <div class="space-y-3 max-w-2xl mx-auto relative z-10">
            <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Ready to Streamline Your Client Invoicing?</h2>
            <p class="text-xs sm:text-sm font-bold text-slate-100/90 leading-relaxed">
              Join hundreds of agency owners and consultants who manage client accounts, track projects, and issue invoices with Clavio.
            </p>
          </div>

          <div class="flex flex-col sm:flex-row items-center justify-center gap-4 relative z-10 pt-2">
            <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-3.5 text-xs font-black rounded-xl bg-slate-950 text-white hover:bg-slate-900 transition-all shadow-lg">
              Create Business Account
            </a>
            <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-8 py-3.5 text-xs font-black rounded-xl bg-white/20 text-white hover:bg-white/30 backdrop-blur-md transition-all">
              Launch Live Portal
            </a>
          </div>
        </div>
      </section>

      <!-- CONTACT & SUPPORT SECTION -->
      <section id="contact" class="py-20 px-4 sm:px-8 border-t border-[var(--border-color)] bg-[var(--bg-sidebar)]/50">
        <div class="max-w-5xl mx-auto space-y-10">
          <div class="text-center space-y-3 max-w-2xl mx-auto">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--primary-light)] text-[var(--primary-text)] font-mono text-[11px] font-bold">
              CONTACT & SUPPORT
            </div>
            <h2 class="text-3xl font-black text-[var(--text-main)] tracking-tight">We're Here to Support Your Growth</h2>
            <p class="text-xs sm:text-sm text-[var(--text-muted)] leading-relaxed">Have questions about Clavio, multi-tenant workspace setup, or enterprise billing? Reach out to our team anytime.</p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="clavio-card p-6 space-y-3 relative overflow-hidden">
              <div class="w-10 h-10 rounded-xl bg-cyan-500/10 text-cyan-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 17a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10z"/><polyline points="22,7 12,13 2,7"/></svg>
              </div>
              <h3 class="text-base font-extrabold text-[var(--text-main)]">Customer Support</h3>
              <p class="text-xs text-[var(--text-muted)]">Get assistance with invoicing, client portal setup, and team permissions.</p>
              <a href="mailto:support@clavio.io" class="inline-block text-xs font-black text-[var(--primary-text)] hover:underline">support@clavio.io →</a>
            </div>

            <div class="clavio-card p-6 space-y-3 relative overflow-hidden">
              <div class="w-10 h-10 rounded-xl bg-teal-500/10 text-teal-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
              </div>
              <h3 class="text-base font-extrabold text-[var(--text-main)]">Sales & Licensing</h3>
              <p class="text-xs text-[var(--text-muted)]">Discuss custom enterprise volume pricing, SLAs, and dedicated migration.</p>
              <a href="mailto:sales@clavio.io" class="inline-block text-xs font-black text-teal-500 hover:underline">sales@clavio.io →</a>
            </div>

            <div class="clavio-card p-6 space-y-3 relative overflow-hidden">
              <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-500 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
              </div>
              <h3 class="text-base font-extrabold text-[var(--text-main)]">Live Operations</h3>
              <p class="text-xs text-[var(--text-muted)]">24/7 continuous health checks across multi-region infrastructure.</p>
              <span class="inline-flex items-center gap-1.5 text-xs font-mono font-bold text-emerald-500"><span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> 99.99% Uptime Active</span>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- SAAS FOOTER -->
    <footer class="py-12 px-4 sm:px-8 border-t border-[var(--border-color)] bg-[var(--bg-sidebar)] text-xs text-[var(--text-muted)]">
      <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 pb-8 border-b border-[var(--border-color)]">
        <!-- Col 1: Brand Info -->
        <div class="space-y-3">
          <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-lg bg-gradient-to-tr from-cyan-500 to-teal-400 p-0.5 shrink-0">
              <div class="w-full h-full bg-[var(--bg-card)] rounded-[6px] flex items-center justify-center">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M19 6.5A9 9 0 1 0 19 17.5" stroke="url(#c-footer-outer)" stroke-width="3" stroke-linecap="round"/>
                  <path d="M15 9.5A4.5 4.5 0 1 0 15 14.5" stroke="#22d3ee" stroke-width="2.5" stroke-linecap="round"/>
                  <defs>
                    <linearGradient id="c-footer-outer" x1="4" y1="3" x2="20" y2="21" gradientUnits="userSpaceOnUse">
                      <stop stop-color="#22d3ee"/>
                      <stop offset="0.5" stop-color="#2dd4bf"/>
                      <stop offset="1" stop-color="#10b981"/>
                    </linearGradient>
                  </defs>
                </svg>
              </div>
            </div>
            <span class="font-black text-base text-[var(--text-main)]">Clavio</span>
          </div>
          <p class="text-[11px] leading-relaxed">
            The modern client portal and billing engine for independent agencies, studios, and consultants.
          </p>
        </div>

        <!-- Col 2: Product -->
        <div class="space-y-2">
          <span class="text-[10px] font-extrabold uppercase tracking-wider text-[var(--text-main)] block">Product</span>
          <a href="#features" class="block hover:text-[var(--primary-text)]">Client Directory</a>
          <a href="#features" class="block hover:text-[var(--primary-text)]">Internal Projects</a>
          <a href="#features" class="block hover:text-[var(--primary-text)]">Invoice Engine</a>
          <a href="#features" class="block hover:text-[var(--primary-text)]">Document Vault</a>
        </div>

        <!-- Col 3: Resources -->
        <div class="space-y-2">
          <span class="text-[10px] font-extrabold uppercase tracking-wider text-[var(--text-main)] block">Resources</span>
          <a href="#interactive-demo" class="block hover:text-[var(--primary-text)]">Interactive Demo</a>
          <a href="#roi-calculator" class="block hover:text-[var(--primary-text)]">ROI Calculator</a>
          <a href="#pricing" class="block hover:text-[var(--primary-text)]">SaaS Pricing</a>
          <a href="#faq" class="block hover:text-[var(--primary-text)]">FAQ & Security</a>
        </div>

        <!-- Col 4: Status -->
        <div class="space-y-2">
          <span class="text-[10px] font-extrabold uppercase tracking-wider text-[var(--text-main)] block">Platform Status</span>
          <div class="p-3 rounded-xl bg-[var(--bg-card)] border border-[var(--border-color)] space-y-1">
            <div class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
              <span class="font-bold text-[var(--text-main)]">Systems Operational</span>
            </div>
            <span class="text-[10px] text-[var(--text-muted)] block">v2.5 Release • 99.99% Uptime</span>
          </div>
        </div>
      </div>

      <div class="max-w-6xl mx-auto pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p>© 2026 Clavio Inc. All rights reserved.</p>
        <div class="flex items-center gap-4 text-[11px]">
          <a href="#faq" class="hover:text-[var(--primary-text)]">Privacy Policy</a>
          <a href="#faq" class="hover:text-[var(--primary-text)]">Terms of Service</a>
          <a href="#faq" class="hover:text-[var(--primary-text)]">Security</a>
        </div>
      </div>
    </footer>

  </body>
</html>


