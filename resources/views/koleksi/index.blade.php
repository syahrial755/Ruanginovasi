@extends('layouts.app')
@section('judul', 'Koleksi Saya')

@section('konten')
<h1 class="h3 fw-bold">Ide tersimpan</h1>
<div class="row g-4 mb-4">
    @forelse ($ideas as $idea)
        <div class="col-12 col-md-6 col-lg-4"><x-kartu-ide :idea="$idea" /></div>
    @empty
        <p class="text-secondary">Belum ada ide tersimpan.</p>
    @endforelse
</div>
{{ $ideas->links() }}

<h2 class="h4 fw-bold mt-4">Kreator yang diikuti</h2>
@forelse ($kreator as $item)
    <div class="card mb-2 kartu-konten">
        <div class="card-body d-flex justify-content-between align-items-center">
            <span><i class="bi bi-person-circle"></i> {{ $item->nama }} <span class="text-secondary">{{ '@'.$item->username }}</span></span>
            <form method="POST" action="{{ route('kreator.ikuti', $item->id_user) }}">
                @csrf
                <button class="btn btn-sm btn-outline-primary">Berhenti mengikuti</button>
            </form>
        </div>
    </div>
@empty
    <p class="text-secondary">Anda belum mengikuti siapa pun.</p>
@endforelse
@endsection
