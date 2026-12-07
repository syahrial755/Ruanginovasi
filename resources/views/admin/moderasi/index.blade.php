@extends('layouts.admin')
@section('judul', 'Moderasi Ide')

@section('konten')
<h1 class="h3 fw-bold">Moderasi Ide</h1>

<div class="d-flex flex-wrap gap-2 mb-3">
    @foreach (\App\Models\Idea::LABEL_STATUS as $kunci => $label)
        <a href="{{ route('admin.moderasi.index', ['status' => $kunci]) }}" class="chip @if ($status === $kunci) chip-aktif @endif">{{ $label }}</a>
    @endforeach
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Judul</th><th>Pembuat</th><th>Kategori</th><th>Diperbarui</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($ideas as $idea)
                    <tr>
                        <td class="fw-semibold">{{ $idea->judul }}</td>
                        <td>{{ $idea->user->nama }}</td>
                        <td>{{ $idea->category->nama_kategori }}</td>
                        <td class="text-nowrap">{{ $idea->updated_at->translatedFormat('d M Y H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.moderasi.show', $idea->id_ide) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Periksa</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada ide.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $ideas->links() }}</div>
    </div>
</div>
@endsection
