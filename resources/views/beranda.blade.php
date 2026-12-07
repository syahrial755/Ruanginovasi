@extends('layouts.app')

@section('konten')
<section class="pembuka text-center mb-4">
    <h1 class="display-6 fw-bold">Bagikan ide, wujudkan inovasi</h1>
    <p class="mb-4">Temukan gagasan kreatif dan berkolaborasi dengan para kreator.</p>
    <form method="GET" action="{{ route('beranda') }}" class="pencarian mx-auto d-flex gap-2" role="search">
        @if ($kategori)
            <input type="hidden" name="kategori" value="{{ $kategori }}">
        @endif
        <input type="search" name="q" value="{{ $kataKunci }}" class="form-control" placeholder="Cari ide atau tag..." aria-label="Cari ide">
        <button class="btn btn-light text-primary"><i class="bi bi-search"></i> Cari</button>
    </form>
    @guest
        <a href="{{ route('registrasi') }}" class="btn btn-outline-light mt-3">Mulai berbagi ide</a>
    @endguest
</section>

@if ($categories->isNotEmpty())
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('beranda', array_filter(['q' => $kataKunci])) }}" class="chip @if (! $kategori) chip-aktif @endif">Semua</a>
        @foreach ($categories as $item)
            <a href="{{ route('beranda', array_filter(['q' => $kataKunci, 'kategori' => $item->slug])) }}"
               class="chip @if ($kategori === $item->slug) chip-aktif @endif">{{ $item->nama_kategori }}</a>
        @endforeach
    </div>
@endif

<div class="row g-4">
    @forelse ($ideas as $idea)
        <div class="col-12 col-md-6 col-lg-4">
            <x-kartu-ide :idea="$idea" />
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-inbox display-4 text-secondary"></i>
            <p class="mt-2">Belum ada ide yang sesuai.</p>
            @if ($kataKunci || $kategori)
                <a href="{{ route('beranda') }}" class="btn btn-primary">Hapus pencarian</a>
            @endif
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $ideas->links() }}</div>
@endsection
