<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function formLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $kredensial = $request->validated() + ['is_active' => true];

        if (! Auth::attempt($kredensial)) {
            return back()
                ->withInput($request->only('email'))
                ->with('gagal', 'Email atau kata sandi salah, atau akun dinonaktifkan.');
        }

        $request->session()->regenerate();

        return redirect()->intended(Auth::user()->halamanUtama())
            ->with('sukses', 'Selamat datang, '.Auth::user()->nama.'.');
    }

    public function formRegistrasi(): View
    {
        return view('auth.register');
    }

    public function registrasi(RegisterRequest $request): RedirectResponse
    {
        // role (member) dan is_active (true) memakai nilai default database
        $user = User::create($request->validated());

        Auth::login($user->refresh());
        $request->session()->regenerate();

        return redirect()->intended($user->halamanUtama())
            ->with('sukses', 'Registrasi berhasil. Selamat datang di RuangInovasi.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('sukses', 'Anda telah keluar.');
    }
}
