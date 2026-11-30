{{-- WargaNet Pastel Blue · Detail UMKM + Poke --}}
@extends('layouts.app')

@section('content')
@php
  $ci = $b->latestCheckIn;
  $state = $b->locationState();
  $pk = config('warganet.poke_status');
  $pkCol = ['pending' => 'badge-pill-yellow', 'accepted' => 'badge-pill-green', 'declined' => 'badge-pill-red', 'cancelled' => 'badge-pill-blue', 'expired' => 'badge-pill-blue'];
  $role = auth()->user()->role ?? null;
@endphp

<div class="mb-3">
  <a href="/businesses" class="btn-pill btn-pill-outline btn-pill-sm">← Kembali ke Daftar UMKM</a>
</div>

@error('poke')
  <div class="app-alert app-alert-danger"><div>{{ $message }}</div></div>
@enderror

<div class="row g-4">
  <div class="col-lg-7">
    <div class="app-card p-3 mb-4">
      <div class="rounded overflow-hidden mb-3" style="background: #f8fafc; border: 1px solid var(--color-border-subtle); height: 260px;">
        <img src="{{ !empty($b->image_path) ? asset('storage/'.$b->image_path) : asset('images/wargamart-mascot.png') }}"
             onerror="this.onerror=null;this.src='{{ asset('images/wargamart-mascot.png') }}';"
             alt="{{ $b->name }}" class="w-100 h-100 object-fit-cover">
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
        <span class="badge-pill badge-pill-blue">{{ $b->category }}</span>
        @if($b->delivery_available)<span class="badge-pill badge-pill-green">Menerima permintaan antar</span>@endif
      </div>
      <h1 class="h4 fw-bold mb-2 text-dark">{{ $b->name }}</h1>
      <div class="mb-3">@include('partials.business-status', ['b' => $b])</div>
      <p class="text-muted" style="line-height: 1.65;">{{ $b->description }}</p>

      <div class="pt-3 border-top small" style="border-color: var(--color-border-subtle) !important;">
        <div class="text-muted mb-1">
          <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
          {{ $b->address }}
        </div>
        @if($b->operating_hours)
          <div class="text-muted mb-1 font-monospace">
            <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Jam buka: {{ $b->operating_hours }}
          </div>
        @endif
      
      </div>
    </div>

    <div class="app-card p-3">
      @if($b->service_type === 'fixed')
  <div class="app-card p-3">
    <div class="app-card-header mb-2"><h2 class="app-card-title">Lokasi Usaha</h2></div>
    <p class="small text-muted mb-0">{{ $b->address }}</p>
  </div>
@else
      <div class="app-card-header mb-2">
        <h2 class="app-card-title">Lokasi Penjual Saat Ini</h2>
        @if($ci)<span class="small text-muted font-monospace">Check-in {{ $ci->checked_in_at->translatedFormat('d M Y · H:i') }} WIB</span>@endif
      </div>
      @endif

      @if($state === 'current')
        <p class="small text-muted mb-2">
          {{ $ci->location_label ?: 'Lokasi dibagikan penjual' }}. Berlaku sampai {{ $ci->expires_at->translatedFormat('H:i') }} WIB.
        </p>
        <div id="map"></div>
      @elseif($state === 'expired')
        <div class="p-3 rounded" style="background: #fffbeb; border: 1px solid #fde68a;">
          <div class="fw-bold small mb-1">Lokasi sudah kedaluwarsa</div>
          <div class="small text-muted">
            Check-in terakhir {{ $ci->checked_in_at->diffForHumans() }}. Ini tidak berarti penjual tutup, coba kirim Poke untuk memastikan.
          </div>
        </div>
      @else
        <div class="p-3 rounded" style="background: var(--color-surface-subtle); border: 1px solid var(--color-border-card);">
          <div class="small text-muted">Penjual belum membagikan lokasi. Kirim Poke untuk bertanya langsung.</div>
        </div>
      @endif
    </div>
  </div>

  <div class="col-lg-5">
    <div class="app-card mb-4">
      <div class="app-card-header mb-2">
        <h2 class="app-card-title">Kirim Poke ke Penjual</h2>
      </div>

      @guest
        <p class="small text-muted">Masuk sebagai warga untuk bertanya langsung ke penjual tanpa membuka nomor pribadi Anda.</p>
        <a href="/login" class="btn-pill btn-pill-primary w-100">Masuk untuk Mengirim Poke</a>
      @elseif($role !== 'resident')
        <p class="small text-muted mb-0">Poke hanya dapat dikirim oleh akun warga.</p>
      @elseif(!$b->user_id)
        <p class="small text-muted mb-0">Usaha ini belum memiliki akun vendor, jadi belum bisa menerima Poke.</p>
      @else
        <form method="post" action="/businesses/{{ $b->id }}/pokes">
          @csrf
          <div class="d-flex flex-column gap-2 mb-3">
            @foreach(config('warganet.inquiry_types') as $k => $v)
              <label class="p-2 px-3 rounded d-flex align-items-center gap-2" style="background: var(--color-surface-subtle); border: 1px solid var(--color-border-card); cursor: pointer;">
                <input type="radio" name="inquiry_type" value="{{ $k }}" class="form-check-input mt-0" @checked(old('inquiry_type', 'still_selling') === $k) required>
                <span class="small fw-semibold">{{ $v }}</span>
              </label>
            @endforeach
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold small text-dark" for="message">Catatan singkat (opsional)</label>
            <textarea id="message" name="message" class="form-textarea-pill" rows="2" maxlength="200" placeholder="Mis. 2 porsi nasi uduk">{{ old('message') }}</textarea>
          </div>
          <button type="submit" class="btn-pill btn-pill-primary w-100">Kirim Poke</button>
          <div class="small text-muted mt-2" style="font-size: 0.75rem;">Nomor telepon pribadi Anda tidak dibagikan ke penjual.</div>
        </form>
      @endguest
    </div>

    @if($myPokes->isNotEmpty())
      <div class="app-card">
        <div class="app-card-header mb-2"><h3 class="app-card-title">Poke Anda ke Usaha Ini</h3></div>
        <div class="d-flex flex-column gap-2">
          @foreach($myPokes as $p)
            <div class="p-2 px-3 rounded" style="background: var(--color-surface-subtle); border: 1px solid var(--color-border-subtle);">
              <div class="d-flex justify-content-between align-items-center gap-2">
                <div class="small fw-semibold">{{ config('warganet.inquiry_types')[$p->inquiry_type] ?? $p->inquiry_type }}</div>
                <span class="badge-pill {{ $pkCol[$p->status] ?? 'badge-pill-blue' }}">{{ $pk[$p->status] ?? $p->status }}</span>
              </div>
              <div class="small text-muted font-monospace">
                {{ $p->created_at->translatedFormat('d M · H:i') }} WIB
                @if($p->responded_at) · dijawab {{ $p->responded_at->translatedFormat('H:i') }} @endif
              </div>
              @if($p->conversation)
                <a href="/resident/conversations/{{ $p->conversation->id }}" class="app-card-action mt-1">Buka percakapan →</a>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</div>
@endsection

@push('js')
@if($b->service_type === 'mobile' && $state === 'current')
<script>
  const m = L.map('map', { scrollWheelZoom: false }).setView([{{ (float) $ci->latitude }}, {{ (float) $ci->longitude }}], 16);
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(m);
  L.marker([{{ (float) $ci->latitude }}, {{ (float) $ci->longitude }}]).addTo(m).bindPopup(@json($b->name));
  setTimeout(() => m.invalidateSize(true), 150);
  setTimeout(() => m.invalidateSize(true), 600);
</script>
@endif
@endpush
