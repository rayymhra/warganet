@auth
  @php $role = auth()->user()->role; @endphp
  <div class="pt-2 mt-2 border-top" style="border-color: var(--color-border-subtle);">
    @if($role === 'resident')
      <a href="/resident/reports/create"
        class="sidebar-nav-link {{ request()->is('resident/reports/create') ? 'active' : '' }}">
        <span class="nav-icon"><svg class="svg-icon" viewBox="0 0 24 24">
            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
          </svg></span>
        <span>Kirim Laporan</span>
      </a>
      <a href="/resident/dashboard" class="sidebar-nav-link {{ request()->is('resident/dashboard') ? 'active' : '' }}">
        <span class="nav-icon"><svg class="svg-icon" viewBox="0 0 24 24">
            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
            <path d="M14 2v4a2 2 0 0 0 2 2h4" />
          </svg></span>
        <span>Laporan Saya</span>
      </a>
      <a href="/resident/pokes"
        class="sidebar-nav-link {{ request()->is('resident/pokes*') || request()->is('resident/conversations*') ? 'active' : '' }}">
        <span class="nav-icon"><svg class="svg-icon" viewBox="0 0 24 24">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
          </svg></span>
        <span>Poke Saya</span>
      </a>
      <a href="/resident/vendor-application"
        class="sidebar-nav-link {{ request()->is('resident/vendor-application') ? 'active' : '' }}">
        <span class="nav-icon"><svg class="svg-icon" viewBox="0 0 24 24">
            <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
            <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
            <path d="M2 7h20" />
          </svg></span>
        <span>Jadi Vendor</span>
      </a>
    @elseif($role === 'vendor')
      <a href="/vendor/dashboard" class="sidebar-nav-link {{ request()->is('vendor*') ? 'active' : '' }}">
        <span class="nav-icon"><svg class="svg-icon" viewBox="0 0 24 24">
            <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7" />
            <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
            <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4" />
            <path d="M2 7h20" />
          </svg></span>
        <span>Dashboard Vendor</span>
      </a>
    @else
      <a href="/admin/dashboard" class="sidebar-nav-link {{ request()->is('admin*') ? 'active' : '' }}">
        <span class="nav-icon"><svg class="svg-icon" viewBox="0 0 24 24">
            <path
              d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
            <circle cx="12" cy="12" r="3" />
          </svg></span>
        <span>Panel Pengurus</span>
      </a>
    @endif
  </div>
@endauth