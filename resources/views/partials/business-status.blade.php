@php
  $avCol = ['available' => 'badge-pill-green', 'taking_break' => 'badge-pill-yellow', 'unavailable' => 'badge-pill-red'];
  $mobile = $b->service_type === 'mobile';
  $state = $b->locationState();
  $ci = $b->latestCheckIn;
@endphp
<div class="d-flex flex-wrap gap-1 align-items-center">
  @if($b->user_id)
    <span class="badge-pill {{ $avCol[$b->availability_status] ?? 'badge-pill-blue' }}">{{ config('warganet.availability')[$b->availability_status] ?? '-' }}</span>
  @endif
  @if($mobile)
    <span class="badge-pill badge-pill-blue">Keliling</span>
    @if($state === 'current')
      <span class="badge-pill badge-pill-green">Lokasi terkini · {{ $ci->checked_in_at->format('H:i') }} WIB</span>
    @elseif($state === 'expired')
      <span class="badge-pill badge-pill-yellow">Lokasi kedaluwarsa</span>
    @elseif($b->user_id)
      <span class="badge-pill badge-pill-blue">Belum check-in</span>
    @endif
  @else
    <span class="badge-pill badge-pill-blue">Lokasi tetap</span>
  @endif
</div>