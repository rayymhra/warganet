{{-- WargaNet Pastel Blue · Poke masuk (vendor) --}}
@extends('layouts.app')

@section('content')
@include('vendor._tabs')
@php
  $pk = config('warganet.poke_status');
  $pkCol = ['pending' => 'badge-pill-yellow', 'accepted' => 'badge-pill-green', 'declined' => 'badge-pill-red', 'cancelled' => 'badge-pill-blue', 'expired' => 'badge-pill-blue'];
@endphp

<div class="mb-4">
  <h1 class="h4 fw-bold mb-1">Poke Masuk</h1>
  <div class="small text-muted">Pertanyaan singkat dari warga. Terima untuk membuka percakapan, atau tolak jika tidak bisa melayani.</div>
</div>

@error('poke')<div class="app-alert app-alert-danger"><div>{{ $message }}</div></div>@enderror

<div class="app-card">
  <div class="d-flex flex-column gap-3">
    @forelse($pokes as $p)
      <div class="p-3 rounded" style="background: var(--color-surface-subtle); border: 1px solid var(--color-border-card);">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-1">
          <div>
            <div class="fw-bold text-dark">{{ config('warganet.inquiry_types')[$p->inquiry_type] ?? $p->inquiry_type }}</div>
            <div class="small text-muted font-monospace">{{ $p->resident->name }} · {{ $p->created_at->translatedFormat('d M · H:i') }} WIB</div>
          </div>
          <span class="badge-pill {{ $pkCol[$p->status] ?? 'badge-pill-blue' }}">{{ $pk[$p->status] ?? $p->status }}</span>
        </div>
        @if($p->message)<div class="small text-muted mb-2">"{{ $p->message }}"</div>@endif

        @if($p->status === 'pending')
          <form method="post" action="/vendor/pokes/{{ $p->id }}/respond" class="d-flex gap-2 mt-2">
            @csrf @method('PATCH')
            <button type="submit" name="decision" value="accepted" class="btn-pill btn-pill-primary btn-pill-sm">Terima</button>
            <button type="submit" name="decision" value="declined" class="btn-pill btn-pill-outline btn-pill-sm">Tolak</button>
          </form>
        @elseif($p->conversation)
          <a href="/vendor/conversations/{{ $p->conversation->id }}" class="btn-pill btn-pill-subtle btn-pill-sm mt-2">Buka Percakapan</a>
        @endif
      </div>
    @empty
      <div class="text-center py-5 text-muted small">Belum ada Poke masuk.</div>
    @endforelse
  </div>
</div>
@endsection
