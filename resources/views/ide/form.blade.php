@extends('layouts.app')
@section('judul', $idea->exists ? 'Edit Ide' : 'Unggah Ide')

@section('konten')
<div class="card mx-auto kartu-konten">
    <div class="card-body p-4">
        <h1 class="h4 fw-bold">{{ $idea->exists ? 'Edit ide' : 'Unggah ide' }}</h1>
        <p class="text-secondary">Ide akan ditinjau admin sebelum dipublikasikan.</p>

        <form method="POST" enctype="multipart/form-data"
              action="{{ $idea->exists ? route('ideas.update', $idea->slug) : route('ideas.store') }}">
            @csrf
            @if ($idea->exists)
                @method('PUT')
            @endif

            <x-input nama="judul" label="Judul" :nilai="$idea->judul" maxlength="150" />
            <x-area-teks nama="deskripsi" label="Deskripsi" :nilai="$idea->deskripsi" rows="7" />

            <div class="mb-3">
                <label for="id_kategori" class="form-label">Kategori</label>
                <select id="id_kategori" name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id_kategori }}" @selected(old('id_kategori', $idea->id_kategori) == $category->id_kategori)>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <x-input nama="tags" label="Tag (opsional, pisahkan dengan koma)" :nilai="$idea->tags->pluck('nama_tag')->implode(', ')" :wajib="false" maxlength="255" />
            <x-input nama="gambar" label="Gambar (opsional, maksimal 2 MB)" type="file" :wajib="false" accept=".jpg,.jpeg,.png,.webp" />
            <x-input nama="gambar_url" label="Atau tempel tautan gambar (contoh: https://situs.com/foto.jpg)" type="url" :nilai="$idea->gambar && ! $idea->gambarLokal() ? $idea->gambar : null" :wajib="false" maxlength="255" />

            <button class="btn btn-primary"><i class="bi bi-send"></i> {{ $idea->exists ? 'Simpan perubahan' : 'Unggah ide' }}</button>
            <a href="{{ route('member.dashboard') }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>
@endsection
