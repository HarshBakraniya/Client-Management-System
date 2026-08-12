@include('partials.sidebar')
@include('partials.navbar')
<!doctype html>
<html lang="en" class="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Clavio — Client Portal Workspace</title>
    <link rel="stylesheet" href="D:\clg\SEM-5\projects\Client-Management-System\resources\css\styles.css" />
    <link rel="stylesheet" href="D:\clg\SEM-5\projects\Client-Management-System\resources\css\theme.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  </head>
  <body class="bg-[var(--bg-main)] text-[var(--text-body)] antialiased min-h-screen flex flex-col selection:bg-[var(--primary)] selection:text-slate-950">
    <!-- App Shell Container -->
    <div class="flex min-h-screen">
      <!-- Sidebar Navigation Container -->
      <div id="sidebar-container">
        <!-- Injected via components/sidebar.html or JS -->
      </div>

      <!-- Main Content Area -->
      <div class="flex-1 lg:pl-64 flex flex-col min-h-screen transition-all">
        <!-- Header / Top Navbar Container -->
        <div id="navbar-container">
          <!-- Injected via components/navbar.html or JS -->
        </div>

        <!-- Dynamic Page Workspace -->
        <main id="app-content" class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
          <div class="flex items-center justify-center py-20 text-[var(--text-muted)] text-sm font-bold">
            Loading Workspace...
          </div>
        </main>

        <!-- Footer Container -->
        <div id="footer-container">
          <!-- Injected via components/footer.html or JS -->
        </div>
      </div>
    </div>

    <!-- Modals Backdrop Container -->
    <div id="modal-container" class="hidden fixed inset-0 z-50 overflow-y-auto modal-backdrop p-4 sm:p-6 flex items-center justify-center">
      <!-- Modal card injected dynamically -->
    </div>

    <!-- Printable Invoice Dedicated Hidden Modal Container -->
    <div id="printable-invoice-modal" class="hidden"></div>

    <script type="module" src="/js/data.js"></script>
    <script type="module" src="/js/main.js"></script>
  </body>
</html>
