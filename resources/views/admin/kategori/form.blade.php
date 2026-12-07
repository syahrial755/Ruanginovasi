@extends('layouts.admin')
@section('judul', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('konten')
<div class="card kartu-konten">
    <div class="card-body p-4">
        <h1 class="h4 fw-bold mb-3">{{ $category->exists ? 'Edit kategori' : 'Tambah kategori' }}</h1>
        <form method="POST" action="{{ $category->exists ? route('admin.kategori.update', $category) : route('admin.kategori.store') }}">
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif
            <x-input nama="nama_kategori" label="Nama kategori" :nilai="$category->nama_kategori" maxlength="100" />
            <x-area-teks nama="deskripsi" label="Deskripsi (opsional)" :nilai="$category->deskripsi" :wajib="false" rows="3" />
            <x-input nama="ikon" label="Ikon (opsional, contoh: bi-cpu)" :nilai="$category->ikon" :wajib="false" maxlength="50" />
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>
@endsection
