@if ($idea->gambar)
    <img src="{{ $idea->urlGambar() }}" class="img-fluid" alt="{{ $idea->judul }}" referrerpolicy="no-referrer">
@endif
<div class="card-body p-4">
    <span class="chip">{{ $idea->category->nama_kategori }}</span>
    @if ($idea->status !== 'published')
        <span class="badge text-bg-{{ \App\Models\Idea::WARNA_STATUS[$idea->status] }}">{{ \App\Models\Idea::LABEL_STATUS[$idea->status] }}</span>
    @endif

    <h1 class="h3 fw-bold mt-3">{{ $idea->judul }}</h1>
    <p class="small text-secondary">
        {{ $idea->user->nama }} · {{ $idea->created_at->translatedFormat('d F Y') }}
        <i class="bi bi-eye ms-2"></i> {{ $idea->jumlah_view }}
        <i class="bi bi-heart ms-2"></i> {{ $idea->likes_count }}
        <i class="bi bi-chat ms-2"></i> {{ $idea->comments_count }}
    </p>

    <div style="white-space: pre-line">{{ $idea->deskripsi }}</div>

    <div class="mt-3">
        @foreach ($idea->tags as $tag)
            <a href="{{ route('beranda', ['q' => $tag->nama_tag]) }}" class="text-ungu text-decoration-none me-2">#{{ $tag->nama_tag }}</a>
        @endforeach
    </div>
</div>
