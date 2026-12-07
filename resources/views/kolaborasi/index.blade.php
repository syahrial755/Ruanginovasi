@extends('layouts.app')
@section('judul', 'Kolaborasi')

@section('konten')
@php($label = ['pending' => ['Menunggu', 'warning'], 'accepted' => ['Diterima', 'success'], 'rejected' => ['Ditolak', 'danger']])

@foreach (['Pengajuan masuk' => $masuk, 'Pengajuan saya' => $keluar] as $judul => $daftar)
    <h2 class="h4 fw-bold">{{ $judul }}</h2>
    @forelse ($daftar as $item)
        <div class="card mb-2">
            <div class="card-body">
                <div class="d-flex justify-content-between gap-2">
                    <div>
                        @can('view', $item->idea)
                            <a href="{{ route('ideas.show', $item->idea->slug) }}" class="fw-semibold">{{ $item->idea->judul }}</a>
                        @else
                            <span class="fw-semibold">{{ $item->idea->judul }}</span>
                        @endcan
                        <div class="small text-secondary">
                            {{ $judul === 'Pengajuan masuk' ? 'Dari '.$item->user->nama : 'Pemilik: '.$item->idea->user->nama }}
                            · {{ $item->created_at->diffForHumans() }}
                        </div>
                    </div>
                    <span class="badge align-self-start text-bg-{{ $label[$item->status][1] }}">{{ $label[$item->status][0] }}</span>
                </div>
                <p class="mt-2 mb-0 text-break">{{ $item->pesan }}</p>

                @if ($judul === 'Pengajuan masuk' && $item->status === 'pending')
                    <form method="POST" action="{{ route('kolaborasi.update', $item->id_kolaborasi) }}" class="mt-3 d-flex gap-2">
                        @csrf
                        @method('PATCH')
                        <button name="status" value="accepted" class="btn btn-sm btn-primary">Terima</button>
                        <button name="status" value="rejected" class="btn btn-sm btn-outline-danger">Tolak</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <p class="text-secondary">Belum ada pengajuan.</p>
    @endforelse
    <div class="mb-4">{{ $daftar->links() }}</div>
@endforeach
@endsection
