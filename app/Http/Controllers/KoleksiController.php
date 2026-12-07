<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KoleksiController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('koleksi.index', [
            'ideas' => Idea::published()
                ->whereHas('bookmarks', fn ($q) => $q->where('id_user', $user->id_user))
                ->with(['user', 'category', 'tags'])
                ->withCount(['likes', 'comments'])
                ->latest()
                ->simplePaginate(9),
            'kreator' => $user->following()->orderBy('nama')->get(),
        ]);
    }
}
