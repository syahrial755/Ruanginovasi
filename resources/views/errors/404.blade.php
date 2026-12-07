@extends('layouts.dasar')
@section('judul', 'Halaman tidak ditemukan')

@section('isi')
<main class="container text-center py-5">
    <div class="display-1 fw-bold text-ungu">404</div>
    <h1 class="h3 fw-bold">Halaman tidak ditemukan</h1>
    <p class="text-secondary">Halaman yang Anda cari tidak tersedia.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Ke beranda</a>
</main>
@endsection
