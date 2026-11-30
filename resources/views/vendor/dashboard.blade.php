{{-- WargaNet Pastel Blue · Dashboard vendor --}}
@extends('layouts.app')

@section('content')
@include('vendor._tabs')

<div class="mb-4">
  <h1 class="h4 fw-bold mb-1">Halo, {{ auth()->user()->name }}!</h1>
  <div class="small text-muted">Atur status jualan, bagikan lokasi, dan jawab pertanyaan warga.</div>
</div>

@if(!$b)
  <div class="app-card text-center py-5">
    <div class="fw-bold mb-1">Akun Anda belum terhubung dengan usaha.</div>
    <div class="small text-muted">Hubungi pengurus RT/RW untuk menautkan usaha Anda.</div>
  </div>
@else
@php
  $state = $b->locationState();
  $ci = $b->latestCheckIn;
@endphp

<div class="row g-3 mb-4">
  <div class="col-6 col-md-4">
    <div class="stat-pill-card">
      <div class="stat-icon-circle"><svg class="svg-icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg></div>
      <div class="stat-label mb-1">Status Jualan</div>
      <div class="fw-bold" style="font-family: var(--font-display);">{{ config('warganet.availability')[$b->availability_status] ?? '-' }}</div>
    </div>
  </div>
  <div class="col-6 col-md-4">
    <div class="stat-pill-card">
      <div class="stat-icon-circle"><svg class="svg-icon" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></div>
      <div class="stat-label mb-1">Lokasi</div>
      <div class="fw-bold" style="font-family: var(--font-display);">
        {{ $b->service_type === 'mobile' ? ['current' => 'Terkini', 'expired' => 'Kedaluwarsa', 'none' => 'Belum check-in'][$state] : 'Lokasi tetap' }}
      </div>
    </div>
  </div>
  <div class="col-12 col-md-4">
    <div class="stat-pill-card">
      <div class="stat-icon-circle" style="{{ $pendingPokes ? 'background: #fee2e2; color: #ef4444;' : '' }}"><svg class="svg-icon" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
      <div class="stat-value" style="{{ $pendingPokes ? 'color: var(--color-urgent);' : '' }}">{{ $pendingPokes }}</div>
      <div class="stat-label">Poke Menunggu</div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="app-card mb-4">
      <div class="app-card-header mb-2"><h2 class="app-card-title">Status Ketersediaan</h2></div>
      <form method="post" action="/vendor/business/availability" class="d-flex gap-2 flex-wrap">
        @csrf @method('PATCH')
        <select name="availability_status" class="form-select-pill" style="flex: 1 1 200px;">
          @foreach(config('warganet.availability') as $k => $v)
            <option value="{{ $k }}" @selected($b->availability_status === $k)>{{ $v }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn-pill btn-pill-primary">Simpan Status</button>
      </form>
    </div>

    @if($b->service_type === 'mobile')
    <div class="app-card">
      <div class="app-card-header mb-2">
        <h2 class="app-card-title">Lokasi Saat Ini</h2>
        <a href="/vendor/check-ins" class="app-card-action">Check-in →</a>
      </div>
      @if($state === 'current')
        <div class="p-3 rounded" style="background: #f0fdf4; border: 1px solid #bbf7d0;">
          <div class="fw-bold small">{{ $ci->location_label ?: 'Lokasi dibagikan' }}</div>
          <div class="small text-muted font-monospace">Check-in {{ $ci->checked_in_at->translatedFormat('H:i') }} · berlaku sampai {{ $ci->expires_at->translatedFormat('H:i') }} WIB</div>
        </div>
      @elseif($state === 'expired')
        <div class="p-3 rounded" style="background: #fffbeb; border: 1px solid #fde68a;">
          <div class="fw-bold small">Lokasi kedaluwarsa</div>
          <div class="small text-muted">Check-in terakhir {{ $ci->checked_in_at->diffForHumans() }}. Warga tidak melihatnya sebagai lokasi terkini.</div>
        </div>
      @else
        <div class="small text-muted">Anda belum pernah check-in. Check-in saat mulai berjualan agar warga tahu lokasi Anda.</div>
      @endif
    </div>
    @endif
  </div>

  <div class="col-lg-6">
    <div class="app-card">
      <div class="app-card-header mb-2">
        <h2 class="app-card-title">Pemberitahuan</h2>
        <a href="/vendor/pokes" class="app-card-action">Lihat Poke →</a>
      </div>
      <div class="d-flex flex-column gap-2">
        @forelse($notes as $n)
          <div class="p-3 rounded" style="background: var(--color-surface-subtle); border: 1px solid {{ $unread->contains($n->id) ? 'var(--color-accent)' : 'var(--color-border-subtle)' }};">
            <div class="fw-bold text-dark small mb-1 d-flex align-items-center gap-1">
              <svg class="svg-icon svg-icon-sm text-primary" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
              <span>{{ $n->title }}</span>
              @if($unread->contains($n->id))<span class="badge-pill badge-pill-blue ms-auto">Baru</span>@endif
            </div>
            <div class="small text-muted">{{ $n->message }}</div>
            <div class="small text-muted font-monospace mt-1" style="font-size: 0.72rem;">{{ $n->created_at->diffForHumans() }}</div>
          </div>
        @empty
          <div class="text-center py-4 text-muted small">Belum ada pemberitahuan.</div>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endif
@endsection
