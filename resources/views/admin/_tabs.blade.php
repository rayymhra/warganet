<!-- Tab navigasi pengurus (dipakai semua halaman admin) -->
<div class="admin-tab-bar">
  <a href="/admin/dashboard" class="admin-tab-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
    <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
    <span>Ringkasan</span>
  </a>
  <a href="/admin/reports" class="admin-tab-link {{ request()->is('admin/reports*') ? 'active' : '' }}">
    <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
    <span>Verifikasi Laporan</span>
  </a>
  <a href="/admin/schedules" class="admin-tab-link {{ request()->is('admin/schedules*') ? 'active' : '' }}">
    <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
    <span>Jadwal</span>
  </a>
  <a href="/admin/announcements" class="admin-tab-link {{ request()->is('admin/announcements*') ? 'active' : '' }}">
    <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
    <span>Pengumuman</span>
  </a>
  <a href="/admin/businesses" class="admin-tab-link {{ request()->is('admin/businesses*') ? 'active' : '' }}">
    <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/></svg>
    <span>Usaha</span>
  </a>
  <a href="/admin/vendors" class="admin-tab-link {{ request()->is('admin/vendors*') ? 'active' : '' }}">
    <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    <span>Akun Vendor</span>
  </a>
  <a href="/admin/vendor-applications" class="admin-tab-link {{ request()->is('admin/vendor-applications*') ? 'active' : '' }}">
  <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
  <span>Pengajuan Vendor</span>
</a>
  <a href="/admin/external-alerts" class="admin-tab-link {{ request()->is('admin/external-alerts*') ? 'active' : '' }}">
    <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" x2="22" y1="12" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
    <span>Info Resmi (BMKG)</span>
  </a>
</div>
