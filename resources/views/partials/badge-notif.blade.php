@php($baru = auth()->user()->jumlahNotifBaru())
@if ($baru)
    <span class="badge rounded-pill text-bg-danger">{{ $baru }}</span>
@endif
