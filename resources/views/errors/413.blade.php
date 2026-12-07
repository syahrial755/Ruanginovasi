@extends('layouts.dasar')
@section('judul', 'File terlalu besar')

@section('isi')
<main class="container text-center py-5">
    <div class="display-1 fw-bold text-ungu">413</div>
    <h1 class="h3 fw-bold">File terlalu besar</h1>
    <p class="text-secondary">Ukuran gambar maksimal 2 MB.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Ke beranda</a>
</main>
@endsection
