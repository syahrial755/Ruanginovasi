@extends('layouts.admin')
@section('judul', 'Kelola Kategori')

@section('konten')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Kategori</h1>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Nama</th><th>Deskripsi</th><th>Jumlah ide</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td class="fw-semibold"><i class="bi {{ $category->ikon ?: 'bi-lightbulb' }} text-ungu me-2"></i>{{ $category->nama_kategori }}</td>
                        <td class="text-secondary">{{ Str::limit($category->deskripsi, 60) }}</td>
                        <td>{{ $category->ideas_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.kategori.edit', $category) }}" class="btn btn-sm btn-outline-primary" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.kategori.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $categories->links() }}</div>
    </div>
</div>
@endsection
