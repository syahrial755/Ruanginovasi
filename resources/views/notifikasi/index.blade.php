@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.app')
@section('judul', 'Notifikasi')

@section('konten')
<div class="mx-auto kartu-konten">
    <h1 class="h3 fw-bold mb-3">Notifikasi</h1>

    @forelse ($daftar as $item)
        <div class="card mb-2 @unless ($item->is_read) border-primary @endunless">
            <div class="card-body d-flex justify-content-between align-items-center gap-3">
                <div class="min-w-0 text-break">
                    <div class="@unless ($item->is_read) fw-semibold @endunless">{{ $item->pesan }}</div>
                    <div class="small text-secondary">{{ $item->created_at->diffForHumans() }}</div>
                </div>
                <form method="POST" action="{{ route('notifikasi.buka', $item->id_notif) }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-primary">Buka</button>
                </form>
            </div>
        </div>
    @empty
        <div class="text-center text-secondary py-5">
            <i class="bi bi-bell-slash display-5"></i>
            <p class="mt-2">Belum ada notifikasi.</p>
        </div>
    @endforelse

    <div class="mt-3">{{ $daftar->links() }}</div>
</div>
@endsection
