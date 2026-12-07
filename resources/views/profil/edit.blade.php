@extends($user->isAdmin() ? 'layouts.admin' : 'layouts.app')
@section('judul', 'Profil Saya')

@section('konten')
<div class="card mx-auto kartu-konten">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-4">
            @if ($user->foto)
                <img src="{{ asset('storage/'.$user->foto) }}" alt="Foto profil" width="72" height="72" class="rounded-circle object-fit-cover">
            @else
                <i class="bi bi-person-circle display-4 text-ungu"></i>
            @endif
            <div class="min-w-0 text-break">
                <h1 class="h4 fw-bold mb-0">{{ $user->nama }}</h1>
                <span class="text-secondary">{{ '@'.$user->username }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <x-input nama="nama" label="Nama lengkap" :nilai="$user->nama" maxlength="100" />
            <x-input nama="username" label="Username" :nilai="$user->username" maxlength="50" />
            <x-input nama="email" label="Email" type="email" :nilai="$user->email" maxlength="150" />
            <x-area-teks nama="bio" label="Bio (opsional)" :nilai="$user->bio" :wajib="false" maxlength="1000" rows="3" />
            <x-input nama="foto" label="Foto (opsional, maksimal 2 MB)" type="file" :wajib="false" accept=".jpg,.jpeg,.png,.webp" />

            <h2 class="h6 fw-bold mt-4">Ganti kata sandi (kosongkan jika tidak diganti)</h2>
            <x-input nama="current_password" label="Kata sandi saat ini" type="password" :wajib="false" />
            <x-input nama="password" label="Kata sandi baru" type="password" :wajib="false" />
            <x-input nama="password_confirmation" label="Ulangi kata sandi baru" type="password" :wajib="false" />

            <button class="btn btn-primary">Simpan profil</button>
        </form>
    </div>
</div>
@endsection
