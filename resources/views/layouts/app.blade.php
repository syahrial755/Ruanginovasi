@extends('layouts.dasar')

@section('isi')
<div class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-md bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('beranda') }}">
                <i class="bi bi-lightbulb-fill text-primary"></i> RuangInovasi
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link @if (request()->routeIs('beranda')) active @endif" href="{{ route('beranda') }}">Beranda</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('*.dashboard')) active @endif" href="{{ auth()->user()->halamanUtama() }}">Dasbor</a>
                        </li>
                        @unless (auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link @if (request()->routeIs('koleksi.*')) active @endif" href="{{ route('koleksi.index') }}">Koleksi</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link @if (request()->routeIs('kolaborasi.*')) active @endif" href="{{ route('kolaborasi.index') }}">Kolaborasi</a>
                            </li>
                        @endunless
                    @endauth
                </ul>
                <div class="d-flex flex-column flex-md-row align-items-md-center gap-2 py-2 py-md-0">
                    @guest
                        <a class="btn btn-link text-decoration-none" href="{{ route('login') }}">Masuk</a>
                        <a class="btn btn-primary" href="{{ route('registrasi') }}">Daftar</a>
                    @else
                        @unless (auth()->user()->isAdmin())
                            <a class="btn btn-primary" href="{{ route('ideas.create') }}"><i class="bi bi-plus-lg"></i> Unggah Ide</a>
                        @endunless
                        <a class="btn btn-link text-decoration-none" href="{{ route('notifikasi.index') }}" aria-label="Notifikasi">
                            <i class="bi bi-bell"></i> @include('partials.badge-notif')
                        </a>
                        <a class="text-secondary text-decoration-none" href="{{ route('profil.edit') }}" title="Kelola profil"><i class="bi bi-person-circle"></i> {{ auth()->user()->nama }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-primary w-100"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        @include('partials.flash')
        @yield('konten')
    </main>

    <footer class="border-top bg-white py-3 text-center text-secondary small">
        RuangInovasi – Platform Berbagi Ide, Kreativitas, dan Inovasi
    </footer>
</div>
@endsection
