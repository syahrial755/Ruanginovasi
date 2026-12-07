@extends('layouts.app')
@section('judul', 'Daftar')

@section('konten')
<div class="card kartu-auth mx-auto">
    <div class="card-body p-4">
        <h1 class="h4 fw-bold">Buat akun</h1>
        <p class="text-secondary">Bergabung dan bagikan inovasi Anda.</p>
        <form method="POST" action="{{ route('registrasi') }}">
            @csrf
            <x-input nama="nama" label="Nama lengkap" maxlength="100" autofocus />
            <x-input nama="username" label="Username" maxlength="50" />
            <x-input nama="email" label="Email" type="email" maxlength="150" />
            <x-input nama="password" label="Kata sandi (minimal 8 karakter)" type="password" />
            <x-input nama="password_confirmation" label="Ulangi kata sandi" type="password" />
            <button class="btn btn-primary w-100">Daftar</button>
        </form>
        <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
</div>
@endsection
