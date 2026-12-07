@extends('layouts.app')
@section('judul', $idea->judul)

@section('konten')
<article class="card mx-auto kartu-konten overflow-hidden">
    @include('partials.isi-ide')

    <div class="card-footer bg-white d-flex flex-wrap gap-2 p-3">
        @can('update', $idea)
            <a href="{{ route('ideas.edit', $idea->slug) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
            <form method="POST" action="{{ route('ideas.destroy', $idea->slug) }}" onsubmit="return confirm('Hapus ide ini secara permanen?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
            </form>
        @endcan

        @can('interaksi', $idea)
            <form method="POST" action="{{ route('ideas.suka', $idea->slug) }}">
                @csrf
                <button class="btn {{ $disukai ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="bi {{ $disukai ? 'bi-heart-fill' : 'bi-heart' }}"></i> {{ $disukai ? 'Disukai' : 'Suka' }}
                </button>
            </form>
            <form method="POST" action="{{ route('ideas.bookmark', $idea->slug) }}">
                @csrf
                <button class="btn {{ $disimpan ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="bi {{ $disimpan ? 'bi-bookmark-fill' : 'bi-bookmark' }}"></i> {{ $disimpan ? 'Tersimpan' : 'Simpan' }}
                </button>
            </form>
        @endcan

        @can('ajukan', $idea)
            <form method="POST" action="{{ route('kreator.ikuti', $idea->id_user) }}">
                @csrf
                <button class="btn btn-outline-primary">
                    <i class="bi {{ $diikuti ? 'bi-person-check' : 'bi-person-plus' }}"></i> {{ $diikuti ? 'Berhenti mengikuti' : 'Ikuti kreator' }}
                </button>
            </form>
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#form-kolaborasi" @disabled($menungguKolaborasi)>
                <i class="bi bi-people"></i> {{ $menungguKolaborasi ? 'Kolaborasi diajukan' : 'Ajukan kolaborasi' }}
            </button>
            <button type="button" class="btn btn-link text-danger ms-auto" data-bs-toggle="collapse" data-bs-target="#form-laporan" @disabled($menungguLaporan)>
                <i class="bi bi-flag"></i> {{ $menungguLaporan ? 'Laporan ditinjau' : 'Laporkan' }}
            </button>

            <div class="collapse w-100 @error('pesan') show @enderror" id="form-kolaborasi">
                <form method="POST" action="{{ route('kolaborasi.store', $idea->slug) }}">
                    @csrf
                    <x-area-teks nama="pesan" label="Pesan untuk pemilik ide" maxlength="1000" rows="3" />
                    <button class="btn btn-primary">Kirim pengajuan</button>
                </form>
            </div>
            <div class="collapse w-100 @error('alasan') show @enderror" id="form-laporan">
                <form method="POST" action="{{ route('laporan.store', $idea->slug) }}">
                    @csrf
                    <x-area-teks nama="alasan" label="Alasan laporan" maxlength="1000" rows="3" />
                    <button class="btn btn-danger">Kirim laporan</button>
                </form>
            </div>
        @endcan

        @guest
            <a href="{{ route('ideas.masuk', $idea->slug) }}" class="btn btn-primary">Masuk untuk berinteraksi</a>
        @endguest
    </div>
</article>

<section class="card mx-auto kartu-konten mt-3">
    <div class="card-body p-4">
        <h2 class="h5 fw-bold">Komentar ({{ $idea->comments_count }})</h2>
        @can('interaksi', $idea)
            @include('partials.form-komentar', ['induk' => 0])
        @endcan
        @if ($komentar->isEmpty())
            <p class="text-secondary mb-0">Belum ada komentar.</p>
        @else
            @include('partials.komentar', ['induk' => 0])
        @endif
    </div>
</section>
@endsection
