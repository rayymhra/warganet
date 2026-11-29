{{-- WargaNet Pastel Blue · Poke saya (warga) --}}
@extends('layouts.app')

@section('content')
@php
  $pk = config('warganet.poke_status');
  $pkCol = ['pending' => 'badge-pill-yellow', 'accepted' => 'badge-pill-green', 'declined' => 'badge-pill-red', 'cancelled' => 'badge-pill-blue', 'expired' => 'badge-pill-blue'];
@endphp

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
  <div>
    <h1 class="h4 fw-bold mb-1">Poke Saya</h1>
    <div class="small text-muted">Pantau jawaban penjual atas pertanyaan yang Anda kirim.</div>
  </div>
  <a href="/businesses" class="btn-pill btn-pill-primary">Cari UMKM</a>
</div>

@error('poke')<div class="app-alert app-alert-danger"><div>{{ $message }}</div></div>@enderror

<div class="app-card">
  <div class="d-flex flex-column gap-3">
    @forelse($pokes as $p)
      <div class="p-3 rounded" style="background: var(--color-surface-subtle); border: 1px solid var(--color-border-card);">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-1">
          <div>
            <a href="/businesses/{{ $p->business_id }}" class="fw-bold text-dark text-decoration-none">{{ $p->business->name }}</a>
            <div class="small text-muted">{{ config('warganet.inquiry_types')[$p->inquiry_type] ?? $p->inquiry_type }}</div>
            <div class="small text-muted font-monospace">
              Dikirim {{ $p->created_at->translatedFormat('d M · H:i') }} WIB
              @if($p->responded_at) · dijawab {{ $p->responded_at->translatedFormat('H:i') }} @endif
            </div>
          </div>
          <span class="badge-pill {{ $pkCol[$p->status] ?? 'badge-pill-blue' }}">{{ $pk[$p->status] ?? $p->status }}</span>
        </div>
        @if($p->message)<div class="small text-muted">"{{ $p->message }}"</div>@endif

        <div class="d-flex gap-2 mt-2">
          @if($p->conversation)
            <a href="/resident/conversations/{{ $p->conversation->id }}" class="btn-pill btn-pill-subtle btn-pill-sm">Buka Percakapan</a>
          @endif
          @if($p->status === 'pending')
            <form method="post" action="/resident/pokes/{{ $p->id }}/cancel">
              @csrf @method('PATCH')
              <button type="submit" class="btn-pill btn-pill-outline btn-pill-sm">Batalkan</button>
            </form>
          @endif
        </div>
      </div>
    @empty
      <div class="text-center py-5 text-muted">
        <p class="mb-3">Anda belum pernah mengirim Poke.</p>
        <a href="/businesses" class="btn-pill btn-pill-primary btn-pill-sm">Lihat Daftar UMKM</a>
      </div>
    @endforelse
  </div>
</div>
@endsection
