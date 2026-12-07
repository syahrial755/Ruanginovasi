@props(['idea'])

<article class="card kartu-ide h-100 overflow-hidden">
    @if ($idea->gambar)
        <img src="{{ $idea->urlGambar() }}" class="sampul" alt="{{ $idea->judul }}" loading="lazy" referrerpolicy="no-referrer">
    @else
        <div class="sampul sampul-kosong"><i class="bi {{ $idea->category->ikon ?: 'bi-lightbulb' }}"></i></div>
    @endif
    <div class="card-body d-flex flex-column">
        <span class="chip align-self-start mb-2">{{ $idea->category->nama_kategori }}</span>
        <h2 class="h5 fw-bold">
            <a href="{{ route('ideas.show', $idea->slug) }}" class="stretched-link text-reset text-decoration-none">{{ $idea->judul }}</a>
        </h2>
        <p class="text-secondary small">{{ Str::limit($idea->deskripsi, 110) }}</p>
        <div class="mb-3">
            @foreach ($idea->tags as $tag)
                <span class="small text-ungu me-1">#{{ $tag->nama_tag }}</span>
            @endforeach
        </div>
        <div class="mt-auto d-flex justify-content-between small text-secondary">
            <span>{{ $idea->user->nama }} · {{ $idea->created_at->translatedFormat('d M Y') }}</span>
            <span class="text-nowrap">
                <i class="bi bi-eye"></i> {{ $idea->jumlah_view }}
                <i class="bi bi-heart ms-2"></i> {{ $idea->likes_count }}
                <i class="bi bi-chat ms-2"></i> {{ $idea->comments_count }}
            </span>
        </div>
    </div>
</article>
