{{-- WargaNet Pastel Blue · Pengajuan vendor (pengurus) --}}
@extends('layouts.app')

@section('content')
@include('admin._tabs')
@php
  $col = ['pending' => 'badge-pill-yellow', 'approved' => 'badge-pill-green', 'rejected' => 'badge-pill-red'];
  $lbl = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'];
@endphp

<div class="mb-3">
  <h1 class="h4 fw-bold mb-1">Pengajuan Vendor</h1>
  <div class="small text-muted">Periksa data usaha. Jika disetujui, akun pemohon menjadi vendor dan usahanya otomatis dibuat.</div>
</div>

@error('application')<div class="app-alert app-alert-danger"><div>{{ $message }}</div></div>@enderror

<div class="filter-pills-row mb-4">
  <a href="/admin/vendor-applications" class="filter-pill-item {{ !request('status') ? 'active' : '' }}">Semua</a>
  @foreach($lbl as $k => $v)
    <a href="/admin/vendor-applications?status={{ $k }}" class="filter-pill-item {{ request('status') === $k ? 'active' : '' }}">{{ $v }}</a>
  @endforeach
</div>

<div class="d-flex flex-column gap-3">
  @forelse($items as $a)
    <div class="app-card p-3">
      <div class="row g-3">
        <div class="col-md-3">
          <div class="rounded overflow-hidden" style="height: 120px; background: #f8fafc; border: 1px solid var(--color-border-subtle);">
            <img src="{{ !empty($a->image_path) ? asset('storage/'.$a->image_path) : asset('images/wargamart-mascot.png') }}"
                 onerror="this.onerror=null;this.src='{{ asset('images/wargamart-mascot.png') }}';" alt="" class="w-100 h-100 object-fit-cover">
          </div>
        </div>
        <div class="col-md-9">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-1">
            <div>
              <h2 class="h6 fw-bold mb-0">{{ $a->business_name }}</h2>
              <div class="small text-muted font-monospace">{{ $a->user->name }} · {{ $a->user->email }} · {{ $a->created_at->translatedFormat('d M Y H:i') }} WIB</div>
            </div>
            <span class="badge-pill {{ $col[$a->status] }}">{{ $lbl[$a->status] }}</span>
          </div>
          <div class="d-flex gap-1 flex-wrap mb-2">
            <span class="badge-pill badge-pill-blue">{{ $a->category }}</span>
            <span class="badge-pill badge-pill-blue">{{ config('warganet.service_types')[$a->service_type] ?? $a->service_type }}</span>
          </div>
          <p class="small text-muted mb-1">{{ $a->description }}</p>
          <div class="small text-muted mb-2">Alamat: {{ $a->address }}@if($a->phone) · Kontak: {{ $a->phone }}@endif</div>

          @if($a->status === 'pending')
            <form method="post" class="d-flex gap-2 flex-wrap align-items-center">
              @csrf @method('PATCH')
              <input name="admin_notes" class="form-control-pill" style="flex: 1 1 220px;" placeholder="Catatan (wajib jika menolak)">
              <button type="submit" formaction="/admin/vendor-applications/{{ $a->id }}/approve" class="btn-pill btn-pill-primary btn-pill-sm"
                      onclick="return confirm('Setujui? Akun ini akan menjadi vendor.')">Setujui</button>
              <button type="submit" formaction="/admin/vendor-applications/{{ $a->id }}/reject" class="btn-pill btn-pill-danger btn-pill-sm">Tolak</button>
            </form>
          @elseif($a->admin_notes)
            <div class="small">Catatan: <em>{{ $a->admin_notes }}</em></div>
          @endif
        </div>
      </div>
    </div>
  @empty
    <div class="app-card text-center py-5 text-muted">Belum ada pengajuan vendor.</div>
  @endforelse
</div>
@endsection
