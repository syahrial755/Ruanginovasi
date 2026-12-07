@extends('layouts.admin')
@section('judul', 'Tinjau Laporan')

@section('konten')
<a href="{{ route('admin.laporan.index') }}" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Kembali</a>

<div class="card kartu-konten mb-3">
    <div class="card-body p-4">
        <div class="mb-2">Dilaporkan oleh <strong>{{ $report->user->nama }}</strong> @include('partials.status-laporan')</div>
        <p class="mb-0 text-break">{{ $report->alasan }}</p>
    </div>
</div>

<article class="card kartu-konten overflow-hidden mb-3">
    @include('partials.isi-ide')
</article>

@if ($report->status === 'pending')
    <div class="card kartu-konten">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.laporan.terbukti', $report->id_laporan) }}" class="mb-3">
                @csrf
                @method('PATCH')
                <x-area-teks nama="alasan" label="Alasan penolakan ide (dikirim ke pembuat)" maxlength="500" rows="3" />
                <button class="btn btn-danger"><i class="bi bi-flag"></i> Laporan terbukti, tolak ide</button>
            </form>
            <form method="POST" action="{{ route('admin.laporan.abaikan', $report->id_laporan) }}">
                @csrf
                @method('PATCH')
                <button class="btn btn-outline-primary">Tidak terbukti</button>
            </form>
        </div>
    </div>
@endif
@endsection
