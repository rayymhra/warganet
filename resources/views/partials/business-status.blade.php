{{-- Pil status ketersediaan + status lokasi. Pakai: @include('partials.business-status', ['b' => $b]) --}}
@php
  $avCol = ['available' => 'badge-pill-green', 'taking_break' => 'badge-pill-yellow', 'unavailable' => 'badge-pill-red'];
  $state = $b->locationState();
  $ci = $b->latestCheckIn;
@endphp
<div class="d-flex flex-wrap gap-1 align-items-center">
  @if($b->user_id)
    <span class="badge-pill {{ $avCol[$b->availability_status] ?? 'badge-pill-blue' }}">{{ config('warganet.availability')[$b->availability_status] ?? '-' }}</span>
  @endif
  @if($state === 'current')
    <span class="badge-pill badge-pill-green" title="Check-in {{ $ci->checked_in_at->translatedFormat('d M H:i') }} WIB">Lokasi terkini · {{ $ci->checked_in_at->format('H:i') }} WIB</span>
  @elseif($state === 'expired')
    <span class="badge-pill badge-pill-yellow" title="Check-in terakhir {{ $ci->checked_in_at->translatedFormat('d M H:i') }} WIB">Lokasi kedaluwarsa</span>
  @elseif($b->user_id)
    <span class="badge-pill badge-pill-blue">Belum check-in</span>
  @endif
</div>
