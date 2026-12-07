<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminKomentarController extends Controller
{
    public function index(): View
    {
        return view('admin.komentar.index', [
            'comments' => Comment::with(['user', 'idea'])->latest()->orderByDesc('id_komentar')->simplePaginate(10),
        ]);
    }

    // Balasan ikut terhapus oleh foreign key cascade
    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('sukses', 'Komentar beserta balasannya dihapus.');
    }
}
