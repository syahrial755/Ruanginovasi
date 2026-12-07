@extends('layouts.admin')
@section('judul', 'Periksa Ide')

@section('konten')
<a href="{{ route('admin.moderasi.index') }}" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Kembali</a>

<article class="card kartu-konten overflow-hidden mb-3">
    @include('partials.isi-ide')
</article>

@if ($idea->status === 'pending')
    <div class="card kartu-konten">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.moderasi.setujui', $idea->id_ide) }}" class="mb-4">
                @csrf
                @method('PATCH')
                <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Setujui dan publikasikan</button>
            </form>
            <form method="POST" action="{{ route('admin.moderasi.tolak', $idea->id_ide) }}">
                @csrf
                @method('PATCH')
                <x-area-teks nama="alasan" label="Alasan penolakan" maxlength="500" rows="3" />
                <button class="btn btn-outline-danger"><i class="bi bi-x-lg"></i> Tolak ide</button>
            </form>
        </div>
    </div>
@endif
@endsection
