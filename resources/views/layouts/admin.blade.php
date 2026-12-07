@extends('layouts.dasar')

@section('isi')
<div class="d-lg-flex min-vh-100">
    <header class="d-lg-none d-flex align-items-center gap-3 bg-white border-bottom p-3">
        <button class="btn btn-outline-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Buka menu">
            <i class="bi bi-list"></i>
        </button>
        <span class="fw-bold">RuangInovasi Admin</span>
    </header>

    <aside class="offcanvas-lg offcanvas-start sidebar" id="sidebar" tabindex="-1">
        <div class="offcanvas-header">
            <span class="fw-bold">Menu</span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-3 h-100">
            <div class="fw-bold fs-5 mb-4 d-none d-lg-block"><i class="bi bi-lightbulb-fill text-primary"></i> RuangInovasi</div>
            <nav class="nav nav-pills flex-column gap-1">
                <a class="nav-link @if (request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-grid me-2"></i>Dasbor
                </a>
                <a class="nav-link @if (request()->routeIs('admin.kategori.*')) active @endif" href="{{ route('admin.kategori.index') }}">
                    <i class="bi bi-tags me-2"></i>Kategori
                </a>
                <a class="nav-link @if (request()->routeIs('admin.moderasi.*')) active @endif" href="{{ route('admin.moderasi.index') }}">
                    <i class="bi bi-shield-check me-2"></i>Moderasi Ide
                </a>
                <a class="nav-link @if (request()->routeIs('admin.laporan.*')) active @endif" href="{{ route('admin.laporan.index') }}">
                    <i class="bi bi-flag me-2"></i>Laporan
                </a>
                <a class="nav-link @if (request()->routeIs('admin.komentar.*')) active @endif" href="{{ route('admin.komentar.index') }}">
                    <i class="bi bi-chat-dots me-2"></i>Komentar
                </a>
                <a class="nav-link @if (request()->routeIs('admin.pengguna.*')) active @endif" href="{{ route('admin.pengguna.index') }}">
                    <i class="bi bi-people me-2"></i>Pengguna
                </a>
                <a class="nav-link @if (request()->routeIs('notifikasi.*')) active @endif" href="{{ route('notifikasi.index') }}">
                    <i class="bi bi-bell me-2"></i>Notifikasi @include('partials.badge-notif')
                </a>
                <a class="nav-link" href="{{ route('beranda') }}"><i class="bi bi-house me-2"></i>Beranda</a>
            </nav>
            <div class="mt-auto pt-4">
                <a class="d-block small text-secondary text-decoration-none mb-2" href="{{ route('profil.edit') }}" title="Kelola profil"><i class="bi bi-person-circle"></i> {{ auth()->user()->nama }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-primary w-100"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                </form>
            </div>
        </div>
    </aside>

    <main class="flex-grow-1 p-3 p-lg-4 min-w-0">
        @include('partials.flash')
        @yield('konten')
    </main>
</div>
@endsection
