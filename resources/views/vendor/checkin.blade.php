{{-- WargaNet Pastel Blue · Check-in lokasi manual (satu kali, tanpa pelacakan latar belakang) --}}
@extends('layouts.app')

@section('content')
@include('vendor._tabs')

@php
  $state = $b->locationState();
  $ci = $b->latestCheckIn;
@endphp

<div class="mb-4">
  <h1 class="h4 fw-bold mb-1">Check-in Lokasi</h1>
  <div class="small text-muted">Bagikan tempat Anda berjualan sekarang. Lokasi hanya dibaca satu kali saat Anda menekan tombol, tidak dilacak terus-menerus.</div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="app-card p-3">
      <div class="d-flex gap-2 flex-wrap mb-2">
        <button type="button" class="btn-pill btn-pill-primary" id="btnGps">
          <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
          <span>Ambil Lokasi Saya</span>
        </button>
        <span class="small text-muted align-self-center">atau sentuh peta / geser penanda untuk memilih titik sendiri.</span>
      </div>
      <div id="map" class="mb-2"></div>
      <div id="preview" class="small text-muted">Belum ada titik dipilih.</div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="app-card mb-4">
      <div class="app-card-header mb-2"><h2 class="app-card-title">Konfirmasi Check-in</h2></div>
      <form method="post" action="/vendor/check-ins" id="formCheckin">
        @csrf
        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">
        <div class="mb-3">
          <label class="form-label fw-bold small text-dark" for="location_label">Keterangan lokasi (opsional)</label>
          <input id="location_label" name="location_label" class="form-control-pill" maxlength="150" placeholder="Mis. Depan Balai Warga RW 03">
        </div>
        <div class="p-3 rounded mb-3 small" style="background: #eff6ff; border: 1px solid #bfdbfe;">
          Warga yang membuka halaman usaha Anda dapat melihat titik ini beserta jam check-in. Lokasi otomatis tidak lagi dianggap terkini setelah {{ config('warganet.checkin_hours') }} jam.
        </div>
        <button type="submit" class="btn-pill btn-pill-primary w-100 py-2" id="btnConfirm" disabled>Konfirmasi Check-in</button>
      </form>
    </div>

    @if($state === 'current')
      <div class="app-card mb-4">
        <div class="fw-bold small mb-1">Check-in aktif</div>
        <div class="small text-muted mb-2">{{ $ci->location_label ?: 'Lokasi dibagikan' }} · sampai {{ $ci->expires_at->translatedFormat('H:i') }} WIB</div>
        <form method="post" action="/vendor/check-ins/current" onsubmit="return confirm('Akhiri check-in sekarang?')">
          @csrf @method('DELETE')
          <button type="submit" class="btn-pill btn-pill-danger btn-pill-sm">Akhiri Check-in</button>
        </form>
      </div>
    @endif
  </div>
</div>

<div class="app-card mt-4">
  <div class="app-card-header mb-2"><h2 class="app-card-title">Riwayat Check-in</h2></div>
  <div class="d-flex flex-column gap-2">
    @forelse($history as $h)
      <div class="p-2 px-3 rounded d-flex justify-content-between align-items-center flex-wrap gap-2" style="background: var(--color-surface-subtle); border: 1px solid var(--color-border-subtle);">
        <div>
          <div class="small fw-semibold">{{ $h->location_label ?: number_format($h->latitude, 5).', '.number_format($h->longitude, 5) }}</div>
          <div class="small text-muted font-monospace">{{ $h->checked_in_at->translatedFormat('d M Y · H:i') }} WIB</div>
        </div>
        <span class="badge-pill {{ $h->isActive() ? 'badge-pill-green' : 'badge-pill-yellow' }}">{{ $h->isActive() ? 'Aktif' : 'Kedaluwarsa' }}</span>
      </div>
    @empty
      <div class="text-center py-4 text-muted small">Belum ada riwayat check-in.</div>
    @endforelse
  </div>
</div>
@endsection

@push('js')
<script>
  const m = L.map('map', { scrollWheelZoom: true }).setView([{{ $ci ? (float) $ci->latitude : -6.9 }}, {{ $ci ? (float) $ci->longitude : 107.0 }}], {{ $ci ? 16 : 13 }});
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(m);
  let pin = null;

  function pilih(lat, lng, zoom) {
    if (pin) { pin.setLatLng([lat, lng]); }
    else {
      pin = L.marker([lat, lng], { draggable: true }).addTo(m);
      pin.on('dragend', () => { const p = pin.getLatLng(); pilih(p.lat, p.lng, null); });
    }
    if (zoom) m.setView([lat, lng], zoom);
    document.getElementById('latitude').value = lat.toFixed(7);
    document.getElementById('longitude').value = lng.toFixed(7);
    document.getElementById('preview').textContent = 'Titik dipilih: ' + lat.toFixed(5) + ', ' + lng.toFixed(5) + '. Periksa lalu tekan Konfirmasi Check-in.';
    document.getElementById('btnConfirm').disabled = false;
  }

  // Lokasi dibaca SEKALI, hanya setelah tombol ditekan.
  document.getElementById('btnGps').onclick = () => {
    if (!navigator.geolocation) { alert('Perangkat Anda tidak mendukung lokasi otomatis. Pilih titik langsung di peta.'); return; }
    navigator.geolocation.getCurrentPosition(
      p => pilih(p.coords.latitude, p.coords.longitude, 17),
      () => alert('Izin lokasi ditolak atau gagal. Anda bisa mencoba lagi atau memilih titik langsung di peta.'),
      { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
    );
  };
  m.on('click', e => pilih(e.latlng.lat, e.latlng.lng, null));

  setTimeout(() => m.invalidateSize(true), 100);
  setTimeout(() => m.invalidateSize(true), 500);
</script>
@endpush
