@extends('layouts.dasar')
@section('judul', 'Terjadi kesalahan')

@section('isi')
<main class="container text-center py-5">
    <div class="display-1 fw-bold text-ungu">500</div>
    <h1 class="h3 fw-bold">Terjadi kesalahan</h1>
    <p class="text-secondary">Silakan coba lagi beberapa saat lagi.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Ke beranda</a>
</main>
@endsection
