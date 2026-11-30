{{-- WargaNet Pastel Blue · Pengajuan jadi vendor --}}
@extends('layouts.app')

@section('content')
@php $pending = $last && $last->status === 'pending'; @endphp

<div class="mb-4">
  <h1 class="h4 fw-bold mb-1">Ajukan Jadi Vendor</h1>
  <div class="small text-muted">Punya usaha di lingkungan ini? Ajukan agar usaha Anda tampil di direktori UMKM. Pengurus RT/RW akan memeriksanya dulu.</div>
</div>

@error('application')<div class="app-alert app-alert-danger"><div>{{ $message }}</div></div>@enderror

@if($last)
  @php
    $col = ['pending' => 'badge-pill-yellow', 'approved' => 'badge-pill-green', 'rejected' => 'badge-pill-red'][$last->status];
    $lbl = ['pending' => 'Menunggu pemeriksaan', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$last->status];
  @endphp
  <div class="app-card p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div>
        <div class="fw-bold">{{ $last->business_name }}</div>
        <div class="small text-muted font-monospace">Diajukan {{ $last->created_at->translatedFormat('d M Y · H:i') }} WIB</div>
      </div>
      <span class="badge-pill {{ $col }}">{{ $lbl }}</span>
    </div>
    @if($last->status === 'rejected' && $last->admin_notes)
      <div class="small mt-2 p-2 px-3 rounded" style="background: #fff5f5; border: 1px solid #fed7d7;">Alasan penolakan: {{ $last->admin_notes }}</div>
    @endif
  </div>
@endif

@unless($pending)
<div class="app-card p-4">
  <form method="post" action="/resident/vendor-application" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-bold small text-dark" for="business_name">Nama usaha</label>
        <input id="business_name" name="business_name" class="form-control-pill" value="{{ old('business_name') }}" required>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold small text-dark" for="category">Kategori</label>
        <select id="category" name="category" class="form-select-pill" required>
          <option value="">— Pilih Kategori —</option>
          @foreach(config('warganet.business_categories') as $c)
            <option value="{{ $c }}" @selected(old('category') === $c)>{{ $c }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold small text-dark" for="service_type">Jenis usaha</label>
        <select id="service_type" name="service_type" class="form-select-pill">
          @foreach(config('warganet.service_types') as $k => $v)
            <option value="{{ $k }}" @selected(old('service_type', 'fixed') === $k)>{{ $v }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold small text-dark" for="phone">Kontak usaha (publik, opsional)</label>
        <input id="phone" name="phone" class="form-control-pill" value="{{ old('phone') }}" placeholder="Kosongkan agar warga memakai Poke">
      </div>
      <div class="col-12">
        <label class="form-label fw-bold small text-dark" for="description">Deskripsi usaha</label>
        <textarea id="description" name="description" class="form-textarea-pill" rows="3" required placeholder="Jual apa / layanan apa (minimal 10 huruf)">{{ old('description') }}</textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold small text-dark" for="address">Alamat / area layanan</label>
        <textarea id="address" name="address" class="form-textarea-pill" rows="2" required>{{ old('address') }}</textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold small text-dark" for="image">Foto usaha (opsional, maks. 2 MB)</label>
        <input id="image" type="file" name="image" accept="image/*" class="form-control form-control-sm">
      </div>
    </div>
    <div class="mt-4 text-end">
      <button type="submit" class="btn-pill btn-pill-primary px-4 py-2">Kirim Pengajuan</button>
    </div>
  </form>
</div>
@endunless
@endsection
