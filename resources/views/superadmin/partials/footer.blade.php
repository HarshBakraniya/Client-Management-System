<!-- Shared Footer Component -->
<footer class="mt-auto py-6 px-4 border-t border-[var(--border-color)] text-xs text-[var(--text-muted)]">
  <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
    <div class="flex items-center gap-2">
      <div class="w-5 h-5 rounded-md bg-cyan-500 text-slate-950 font-black text-xs flex items-center justify-center">C</div>
      <span class="font-bold text-[var(--text-main)]">Clavio - Client Management Platform</span>
      <span class="text-[10px] font-mono text-[var(--text-muted)]">v2.5.0</span>
    </div>

    <div class="flex items-center gap-6">
      <a href="{{ route('home') }}" class="hover:text-[var(--text-main)] transition-colors">Home</a>
      <a href="{{ route('superadmin.dashboard') }}" class="hover:text-[var(--text-main)] transition-colors">App Dashboard</a>
      <span class="text-[var(--text-muted)]">•</span>
      <span>© 2026 Clavio Inc. All rights reserved.</span>
    </div>
  </div>
</footer>