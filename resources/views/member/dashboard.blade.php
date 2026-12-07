@extends('layouts.app')
@section('judul', 'Dasbor Saya')

@section('konten')
<h1 class="h3 fw-bold">Halo, {{ auth()->user()->nama }}</h1>
<p class="text-secondary">Ringkasan statistik ide Anda.</p>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><x-kartu-statistik label="Total ide" :nilai="$totalIde" ikon="bi-lightbulb" /></div>
    <div class="col-6 col-lg-3"><x-kartu-statistik label="Total dilihat" :nilai="$totalView" ikon="bi-eye" /></div>
    <div class="col-6 col-lg-3"><x-kartu-statistik label="Total suka" :nilai="$totalLike" ikon="bi-heart" /></div>
    <div class="col-6 col-lg-3"><x-kartu-statistik label="Total komentar" :nilai="$totalKomentar" ikon="bi-chat" /></div>
</div>

<div class="card">
    <div class="card-body">
        <h2 class="h5 fw-bold">Ide saya</h2>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Dilihat</th><th>Suka</th><th>Komentar</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($ideas as $idea)
                        <tr>
                            <td class="fw-semibold"><a href="{{ route('ideas.show', $idea->slug) }}">{{ $idea->judul }}</a></td>
                            <td>{{ $idea->category->nama_kategori }}</td>
                            <td><span class="badge text-bg-{{ \App\Models\Idea::WARNA_STATUS[$idea->status] }}">{{ \App\Models\Idea::LABEL_STATUS[$idea->status] }}</span></td>
                            <td>{{ $idea->jumlah_view }}</td>
                            <td>{{ $idea->likes_count }}</td>
                            <td>{{ $idea->comments_count }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('ideas.edit', $idea->slug) }}" class="btn btn-sm btn-outline-primary" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('ideas.destroy', $idea->slug) }}" class="d-inline" onsubmit="return confirm('Hapus ide ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-4">Anda belum memiliki ide.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $ideas->links() }}</div>
    </div>
</div>
@endsection
