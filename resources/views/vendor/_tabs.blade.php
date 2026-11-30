<div class="admin-tab-bar">
  <a href="/vendor/dashboard" class="admin-tab-link {{ request()->is('vendor/dashboard') ? 'active' : '' }}">
    <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
    <span>Ringkasan</span>
  </a>

  @if(auth()->user()->business?->service_type === 'mobile')
  <a href="/vendor/check-ins" class="admin-tab-link {{ request()->is('vendor/check-ins*') ? 'active' : '' }}">
    <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
    <span>Check-in Lokasi</span>
  </a>
  @endif

  <a href="/vendor/pokes" class="admin-tab-link {{ request()->is('vendor/pokes*') || request()->is('vendor/conversations*') ? 'active' : '' }}">
    <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
    <span>Poke Masuk</span>
  </a>
  <a href="/vendor/business" class="admin-tab-link {{ request()->is('vendor/business*') ? 'active' : '' }}">
    <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/></svg>
    <span>Profil Usaha</span>
  </a>
</div>
