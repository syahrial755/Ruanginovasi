<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        return view('admin.pengguna.index', [
            'users' => User::where('role', 'member')->withCount('ideas')->orderBy('nama')->simplePaginate(10),
        ]);
    }

    // Admin hanya boleh mengubah is_active milik Member
    public function ubahStatus(User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403);

        $user->is_active = ! $user->is_active;
        $user->save();

        return back()->with('sukses', "Akun {$user->nama} ".($user->is_active ? 'diaktifkan.' : 'dinonaktifkan.'));
    }
}
