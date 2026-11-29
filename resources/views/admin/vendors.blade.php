{{-- WargaNet Pastel Blue · Akun vendor --}}
@extends('layouts.app')

@section('content')
@include('admin._tabs')

<div class="mb-4">
  <h1 class="h4 fw-bold mb-1">Akun Vendor</h1>
  <div class="small text-muted">Pengurus membuat akun untuk pemilik UMKM agar mereka bisa mengatur status, check-in lokasi, dan menjawab Poke.</div>
</div>

<div class="app-card mb-4 p-4">
  <h2 class="h6 fw-bold mb-3">Buat Akun Vendor Baru</h2>
  <form method="post" action="/admin/vendors">
    @csrf
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-bold small text-dark" for="name">Nama pemilik</label>
        <input id="name" name="name" class="form-control-pill" value="{{ old('name') }}" required>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold small text-dark" for="email">Email</label>
        <input id="email" name="email" type="email" class="form-control-pill" value="{{ old('email') }}" required>
      </div>
      <div class="col-md-4">
        <label class="form-label fw-bold small text-dark" for="phone">No. HP (opsional)</label>
        <input id="phone" name="phone" class="form-control-pill" value="{{ old('phone') }}">
      </div>
      <div class="col-md-4">
        <label class="form-label fw-bold small text-dark" for="password">Kata sandi awal</label>
        <input id="password" name="password" type="text" class="form-control-pill" placeholder="Minimal 8 karakter" required>
      </div>
      <div class="col-md-4">
        <label class="form-label fw-bold small text-dark" for="business_id">Tautkan ke usaha</label>
        <select id="business_id" name="business_id" class="form-select-pill">
          <option value="">— Tautkan nanti —</option>
          @foreach($freeBusinesses as $fb)
            <option value="{{ $fb->id }}" @selected(old('business_id') == $fb->id)>{{ $fb->name }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="mt-4 text-end">
      <button type="submit" class="btn-pill btn-pill-primary px-4 py-2">Buat Akun Vendor</button>
    </div>
  </form>
</div>

<div class="app-card p-0 overflow-hidden">
  <div class="p-3 border-bottom" style="border-color: var(--color-border-card);">
    <h3 class="h6 fw-bold mb-0">Vendor Terdaftar ({{ $vendors->count() }})</h3>
  </div>
  <div class="table-responsive">
    <table class="table align-middle mb-0" style="font-size: 0.885rem;">
      <thead style="background: var(--color-surface-subtle); border-bottom: 1px solid var(--color-border-card);">
        <tr>
          <th class="ps-3 py-3 fw-bold text-muted small">VENDOR</th>
          <th class="py-3 fw-bold text-muted small">USAHA</th>
          <th class="pe-3 py-3 text-end fw-bold text-muted small">TINDAKAN</th>
        </tr>
      </thead>
      <tbody>
        @forelse($vendors as $v)
          <tr style="border-bottom: 1px solid var(--color-border-subtle);">
            <td class="ps-3 py-3">
              <div class="fw-bold text-dark">{{ $v->name }}</div>
              <div class="small text-muted font-monospace">{{ $v->email }}</div>
            </td>
            <td class="py-3">
              @if($v->business)
                <a href="/admin/businesses/{{ $v->business->id }}/edit#form-data" class="fw-semibold text-decoration-none" style="color: var(--color-accent);">{{ $v->business->name }}</a>
              @else
                <span class="badge-pill badge-pill-yellow">Belum ditautkan</span>
              @endif
            </td>
            <td class="pe-3 py-3 text-end">
              <form method="post" action="/admin/vendors/{{ $v->id }}" onsubmit="return confirm('Hapus akun vendor ini? Usahanya tetap ada.')" class="d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn-pill btn-pill-danger btn-pill-sm">Hapus Akun</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="3" class="text-center py-5 text-muted">Belum ada akun vendor.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
