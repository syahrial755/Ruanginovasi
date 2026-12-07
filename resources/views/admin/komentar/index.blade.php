@extends('layouts.admin')
@section('judul', 'Komentar')

@section('konten')
<h1 class="h3 fw-bold">Komentar</h1>
<div class="card">
    <div class="card-body table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Komentar</th><th>Penulis</th><th>Ide</th><th>Waktu</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($comments as $comment)
                    <tr>
                        <td class="text-break">{{ $comment->isi }}</td>
                        <td>{{ $comment->user->nama }}</td>
                        <td><a href="{{ route('ideas.show', $comment->idea->slug) }}">{{ $comment->idea->judul }}</a></td>
                        <td class="text-nowrap">{{ $comment->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.komentar.destroy', $comment->id_komentar) }}"
                                  onsubmit="return confirm('Hapus komentar ini beserta balasannya?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada komentar.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $comments->links() }}</div>
    </div>
</div>
@endsection
