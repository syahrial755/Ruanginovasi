@extends('layouts.dasar')
@section('judul', 'Akses ditolak')

@section('isi')
<main class="container text-center py-5">
    <div class="display-1 fw-bold text-ungu">403</div>
    <h1 class="h3 fw-bold">Akses ditolak</h1>
    <p class="text-secondary">Anda tidak memiliki akses ke halaman ini.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Ke beranda</a>
</main>
@endsection
