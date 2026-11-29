{{-- WargaNet Pastel Blue · Percakapan singkat setelah Poke diterima --}}
@extends('layouts.app')

@section('content')
<style>
  .chat-box { display: flex; flex-direction: column; gap: .5rem; max-height: 440px; overflow-y: auto; padding: .25rem; }
  .chat-bubble { max-width: 80%; padding: .55rem .9rem; border-radius: var(--radius-lg); font-size: .885rem; line-height: 1.45; overflow-wrap: anywhere; }
  .chat-bubble.me { align-self: flex-end; background: var(--color-accent); color: #fff; border-bottom-right-radius: .25rem; }
  .chat-bubble.them { align-self: flex-start; background: var(--color-surface-muted); color: var(--color-text-main); border-bottom-left-radius: .25rem; }
  .chat-time { font-size: .68rem; opacity: .75; margin-top: .15rem; font-family: monospace; }
</style>

<div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
  <a href="{{ $backUrl }}" class="btn-pill btn-pill-outline btn-pill-sm">← Kembali</a>
  <h1 class="h5 fw-bold mb-0">{{ $c->business->name }}</h1>
  <span class="small text-muted">· {{ $me->role === 'vendor' ? $c->resident->name : $c->vendor->name }}</span>
</div>

<div class="app-card p-3">
  <div class="p-2 px-3 rounded small mb-3" style="background: #eff6ff; border: 1px solid #bfdbfe;">
    Obrolan ini untuk menanyakan ketersediaan atau pesanan. Pembayaran dan pengantaran diatur sendiri oleh penjual dan pembeli.
  </div>

  <div class="chat-box mb-3" id="chatBox">
    @forelse($c->messages as $msg)
      <div class="chat-bubble {{ $msg->sender_id === $me->id ? 'me' : 'them' }}">
        {{ $msg->body }}
        <div class="chat-time">{{ $msg->created_at->translatedFormat('d M · H:i') }}</div>
      </div>
    @empty
      <div class="text-center text-muted small py-4">Belum ada pesan. Mulai dengan menyapa.</div>
    @endforelse
  </div>

  <form method="post" action="{{ $postUrl }}" class="d-flex gap-2">
    @csrf
    <input name="body" class="form-control-pill" maxlength="1000" placeholder="Tulis pesan..." required autocomplete="off">
    <button type="submit" class="btn-pill btn-pill-primary flex-shrink-0">Kirim</button>
  </form>
  <div class="mt-2"><a href="" class="small text-decoration-none" style="color: var(--color-accent);">Muat ulang pesan</a></div>
</div>
@endsection

@push('js')
<script>
  const box = document.getElementById('chatBox');
  if (box) box.scrollTop = box.scrollHeight;
</script>
@endpush
