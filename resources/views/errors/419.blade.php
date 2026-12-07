@extends('layouts.dasar')
@section('judul', 'Sesi berakhir')

@section('isi')
<main class="container text-center py-5">
    <div class="display-1 fw-bold text-ungu">419</div>
    <h1 class="h3 fw-bold">Sesi berakhir</h1>
    <p class="text-secondary">Muat ulang halaman sebelumnya, lalu coba lagi.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Ke beranda</a>
</main>
@endsection
