{{-- WargaNet Pastel Blue · Registri CRUD pengurus (tambah, edit, hapus, foto UMKM) --}}
@extends('layouts.app')

@section('content')
@include('admin._tabs')

@php
  $editing = !empty($row);
  $val = function ($name, $type) use ($row) {
    $v = old($name, $row?->{$name});
    if ($v instanceof \Carbon\CarbonInterface) return $v->format('Y-m-d');
    if ($type === 'time' && $v) return substr($v, 0, 5);
    return $v;
  };
  $isBiz = $res === 'businesses';
@endphp

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
  <div>
    <h1 class="h4 fw-bold mb-1">Kelola {{ $title }}</h1>
    <div class="small text-muted">Tambah, ubah, atau hapus data resmi rukun warga</div>
  </div>
</div>

<!-- Form tambah / ubah -->
<div class="app-card mb-4 p-4" id="form-data">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div class="d-flex align-items-center gap-2">
      <div class="stat-icon-circle m-0" style="width: 2.2rem; height: 2.2rem;">
        @if($editing)
          <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
        @else
          <svg class="svg-icon svg-icon-sm" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        @endif
      </div>
      <h2 class="h6 fw-bold mb-0">{{ $editing ? 'Ubah' : 'Tambah' }} {{ $title }}{{ $editing ? '' : ' Baru' }}</h2>
    </div>
    @if($editing)
      <a href="/admin/{{ $res }}" class="btn-pill btn-pill-outline btn-pill-sm">Batal ubah</a>
    @endif
  </div>

  <form method="post" action="/admin/{{ $res }}{{ $editing ? '/'.$row->id : '' }}" @if($isBiz) enctype="multipart/form-data" @endif>
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="row g-3">
      @foreach($fields as $name => [$label, $rule, $type])
        <div class="col-md-6">
          <label class="form-label fw-bold small text-dark" for="{{ $name }}">{{ $label }}</label>
          @if($type === 'textarea')
            <textarea id="{{ $name }}" name="{{ $name }}" class="form-textarea-pill" rows="3" @required(str_contains($rule, 'required'))>{{ $val($name, $type) }}</textarea>
          @else
            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" class="form-control-pill" value="{{ $val($name, $type) }}" @required(str_contains($rule, 'required'))>
          @endif
        </div>
      @endforeach

      <div class="col-md-6">
        <label class="form-label fw-bold small text-dark" for="category">Kategori</label>
        <select id="category" name="category" class="form-select-pill" required>
          <option value="">— Pilih Kategori —</option>
          @foreach($cats as $c)
            <option value="{{ $c }}" @selected(old('category', $row?->category) == $c)>{{ $c }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-bold small text-dark" for="status">Status</label>
        <select id="status" name="status" class="form-select-pill">
          @foreach($statuses as $k => $v)
            <option value="{{ $k }}" @selected(old('status', $row?->status) == $k)>{{ $v }}</option>
          @endforeach
        </select>
      </div>

      @if($isBiz)
      <div class="col-md-6">
  <label class="form-label fw-bold small text-dark" for="service_type">Jenis usaha</label>
  <select id="service_type" name="service_type" class="form-select-pill">
    @foreach(config('warganet.service_types') as $k => $v)
      <option value="{{ $k }}" @selected(old('service_type', $row?->service_type ?? 'fixed') === $k)>{{ $v }}</option>
    @endforeach
  </select>
</div>
        <div class="col-md-6">
          <label class="form-label fw-bold small text-dark" for="user_id">Akun Vendor Pemilik (opsional)</label>
          <select id="user_id" name="user_id" class="form-select-pill">
            <option value="">— Dikelola pengurus (tanpa akun vendor) —</option>
            @foreach($vendors as $v)
              <option value="{{ $v->id }}" @selected(old('user_id', $row?->user_id) == $v->id)>{{ $v->name }} ({{ $v->email }})</option>
            @endforeach
          </select>
          <div class="small text-muted mt-1" style="font-size: 0.75rem;">Vendor hanya bisa mengelola usaha yang ditautkan ke akunnya. Buat akun di tab Akun Vendor.</div>
        </div>

        <div class="col-md-6">
          <label class="form-label fw-bold small text-dark" for="image">Foto Usaha (JPG/PNG, maks. 2 MB)</label>
          <input id="image" type="file" name="image" accept="image/*" class="form-control form-control-sm">
          @if($editing && $row->image_path)
            <div class="d-flex align-items-center gap-3 mt-2">
              <img src="{{ asset('storage/'.$row->image_path) }}" alt="Foto {{ $row->name }}" class="rounded border" style="height: 64px; width: 96px; object-fit: cover;">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                <label class="form-check-label small" for="remove_image">Hapus foto ini</label>
              </div>
            </div>
          @endif
        </div>
      @endif

      @if($res === 'announcements')
        <div class="col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_important" value="1" id="is_important" @checked(old('is_important', $row?->is_important))>
            <label class="form-check-label fw-bold small text-dark" for="is_important">
              Tandai sebagai Pengumuman Penting & Mendesak (Badge Merah di Beranda)
            </label>
          </div>
        </div>
      @endif
    </div>

    <div class="mt-4 pt-3 border-top text-end" style="border-color: var(--color-border-card) !important;">
      <button type="submit" class="btn-pill btn-pill-primary px-4 py-2">
        {{ $editing ? 'Simpan Perubahan' : 'Simpan '.$title }}
      </button>
    </div>
  </form>
</div>

<!-- Daftar data -->
<div class="app-card p-0 overflow-hidden">
  <div class="p-3 border-bottom" style="border-color: var(--color-border-card);">
    <h3 class="h6 fw-bold mb-0">Daftar {{ $title }} Terdaftar ({{ count($rows) }})</h3>
  </div>

  <div class="table-responsive">
    <table class="table align-middle mb-0" style="font-size: 0.885rem;">
      <thead style="background: var(--color-surface-subtle); border-bottom: 1px solid var(--color-border-card);">
        <tr>
          <th class="ps-3 py-3 fw-bold text-muted small">NAMA / JUDUL</th>
          <th class="py-3 fw-bold text-muted small">KATEGORI</th>
          <th class="py-3 fw-bold text-muted small">STATUS</th>
          <th class="pe-3 py-3 text-end fw-bold text-muted small">TINDAKAN</th>
        </tr>
      </thead>
      <tbody>
        @forelse($rows as $r)
          <tr style="border-bottom: 1px solid var(--color-border-subtle);" @if($editing && $row->id === $r->id) class="table-active" @endif>
            <td class="ps-3 py-3">
              <div class="d-flex align-items-center gap-2">
                @if($isBiz)
                  <img src="{{ !empty($r->image_path) ? asset('storage/'.$r->image_path) : asset('images/wargamart-mascot.png') }}"
                       onerror="this.onerror=null;this.src='{{ asset('images/wargamart-mascot.png') }}';"
                       alt="" class="rounded border flex-shrink-0" style="height: 44px; width: 60px; object-fit: cover;">
                @endif
                <div>
                  <div class="fw-bold text-dark">{{ $r->title ?? $r->name }}</div>
                  @if($isBiz)
                    <div class="small text-muted">{{ $r->owner ? 'Vendor: '.$r->owner->name : 'Dikelola pengurus' }}</div>
                  @endif
                </div>
              </div>
            </td>
            <td class="py-3"><span class="badge-pill badge-pill-blue">{{ $r->category }}</span></td>
            <td class="py-3"><span class="badge-pill badge-pill-green">{{ $statuses[$r->status] ?? $r->status }}</span></td>
            <td class="pe-3 py-3 text-end">
              <div class="d-inline-flex gap-1">
                <a href="/admin/{{ $res }}/{{ $r->id }}/edit#form-data" class="btn-pill btn-pill-outline btn-pill-sm">Ubah</a>
                <form method="post" action="/admin/{{ $res }}/{{ $r->id }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-pill btn-pill-danger btn-pill-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center py-5 text-muted">Belum ada data {{ $title }} yang tersimpan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
