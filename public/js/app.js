// ===== app.js — Sidebar + Mobile Toggle =====

document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.getElementById('sidebar');
  const mainContent = document.getElementById('main-content');
  const menuToggle = document.getElementById('menu-toggle');
  const sidebarToggle = document.getElementById('sidebar-toggle');
  const overlay = document.getElementById('sidebar-overlay');

  // ── Desktop: collapse/expand sidebar ──
  if (sidebarToggle) {
    sidebarToggle.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
      localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
    });
  }

  // Restore collapse state
  if (localStorage.getItem('sidebarCollapsed') === 'true' && window.innerWidth > 1023) {
    sidebar?.classList.add('collapsed');
  }

  // ── Mobile: open/close sidebar ──
  if (menuToggle) {
    menuToggle.addEventListener('click', () => {
      sidebar.classList.toggle('mobile-open');
      overlay?.classList.toggle('hidden');
    });
  }
});

function closeMobileSidebar() {
  document.getElementById('sidebar')?.classList.remove('mobile-open');
  document.getElementById('sidebar-overlay')?.classList.add('hidden');
}
