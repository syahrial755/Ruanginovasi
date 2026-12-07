@extends('layouts.admin')
@section('judul', 'Kelola Pengguna')

@section('konten')
<h1 class="h3 fw-bold">Akun Pengguna</h1>
<div class="card">
    <div class="card-body table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Nama</th><th>Email</th><th>Jumlah ide</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td class="fw-semibold">{{ $user->nama }} <div class="small text-secondary fw-normal">{{ '@'.$user->username }}</div></td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->ideas_count }}</td>
                        <td><span class="badge text-bg-{{ $user->is_active ? 'success' : 'secondary' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.pengguna.status', $user->id_user) }}"
                                  onsubmit="return confirm('Ubah status akun ini?')">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-primary' }}">
                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada Member.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $users->links() }}</div>
    </div>
</div>
@endsection
