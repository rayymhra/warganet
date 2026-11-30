{{-- WargaNet Pastel Blue · Profil usaha (vendor) --}}
@extends('layouts.app')

@section('content')
@include('vendor._tabs')

<div class="mb-4">
  <h1 class="h4 fw-bold mb-1">Profil Usaha</h1>
  <div class="small text-muted">Nama dan kategori usaha hanya dapat diubah oleh pengurus RT/RW.</div>
</div>

<div class="app-card p-4">
  <div class="d-flex align-items-center gap-2 mb-3">
    <span class="badge-pill badge-pill-blue">{{ $b->category }}</span>
    <h2 class="h5 fw-bold mb-0">{{ $b->name }}</h2>
  </div>

  <form method="post" action="/vendor/business" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
      <div class="col-lg-4">
        <label class="form-label fw-bold small text-dark">Foto Usaha</label>
        <div class="rounded overflow-hidden mb-2" style="background: #f8fafc; border: 1px solid var(--color-border-subtle); height: 170px;">
          <img src="{{ !empty($b->image_path) ? asset('storage/'.$b->image_path) : asset('images/wargamart-mascot.png') }}"
               onerror="this.onerror=null;this.src='{{ asset('images/wargamart-mascot.png') }}';" alt="{{ $b->name }}" class="w-100 h-100 object-fit-cover">
        </div>
        <input type="file" name="image" accept="image/*" class="form-control form-control-sm">
        <div class="small text-muted mt-1" style="font-size: 0.75rem;">JPG/PNG, maksimal 2 MB.</div>
      </div>

      <div class="col-lg-8">
        <div class="mb-3">
          <label class="form-label fw-bold small text-dark" for="description">Deskripsi usaha</label>
          <textarea id="description" name="description" class="form-textarea-pill" rows="3" required>{{ old('description', $b->description) }}</textarea>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold small text-dark" for="address">Alamat / area layanan</label>
          <textarea id="address" name="address" class="form-textarea-pill" rows="2" required>{{ old('address', $b->address) }}</textarea>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label fw-bold small text-dark" for="operating_hours">Jam buka</label>
            <input id="operating_hours" name="operating_hours" class="form-control-pill" value="{{ old('operating_hours', $b->operating_hours) }}">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-bold small text-dark" for="phone">Kontak usaha (publik, opsional)</label>
            <input id="phone" name="phone" class="form-control-pill" value="{{ old('phone', $b->phone) }}">
          </div>
        </div>
        <div class="mb-3">
  <label class="form-label fw-bold small text-dark" for="service_type">Jenis usaha</label>
  <select id="service_type" name="service_type" class="form-select-pill">
    @foreach(config('warganet.service_types') as $k => $v)
      <option value="{{ $k }}" @selected(old('service_type', $b->service_type) === $k)>{{ $v }}</option>
    @endforeach
  </select>
</div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" name="delivery_available" value="1" id="delivery_available" @checked(old('delivery_available', $b->delivery_available))>
          <label class="form-check-label small fw-bold text-dark" for="delivery_available">Saya menerima pertanyaan soal antar</label>
        </div>
        <div class="small text-muted mb-3">Isi kontak hanya jika Anda bersedia nomornya tampil ke publik. Kosongkan agar warga memakai Poke.</div>
        <div class="text-end"><button type="submit" class="btn-pill btn-pill-primary px-4 py-2">Simpan Profil</button></div>
      </div>
    </div>
  </form>
</div>
@endsection
