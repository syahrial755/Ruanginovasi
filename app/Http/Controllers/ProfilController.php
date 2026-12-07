<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfilRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profil.edit', ['user' => $request->user()]);
    }

    public function update(ProfilRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->safe()->only(['nama', 'username', 'email', 'bio']));

        // kata sandi di-hash otomatis oleh cast pada model
        if ($request->filled('password')) {
            $user->password = $request->validated('password');
        }

        $fotoLama = $user->foto;

        if ($request->hasFile('foto')) {
            $user->foto = $request->file('foto')->store('foto', 'public');
        }

        $user->save();

        if ($fotoLama && $fotoLama !== $user->foto) {
            Storage::disk('public')->delete($fotoLama);
        }

        return back()->with('sukses', 'Profil diperbarui.');
    }
}
