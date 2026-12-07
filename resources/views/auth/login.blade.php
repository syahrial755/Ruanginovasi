@extends('layouts.app')
@section('judul', 'Masuk')

@section('konten')
<div class="card kartu-auth mx-auto">
    <div class="card-body p-4">
        <h1 class="h4 fw-bold">Masuk</h1>
        <p class="text-secondary">Lanjutkan berbagi ide Anda.</p>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <x-input nama="email" label="Email" type="email" autofocus />
            <x-input nama="password" label="Kata sandi" type="password" />
            <button class="btn btn-primary w-100">Masuk</button>
        </form>
        <p class="text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('registrasi') }}">Daftar</a></p>
    </div>
</div>
@endsection
