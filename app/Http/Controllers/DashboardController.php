<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $milikSaya = fn ($query) => $query->where('id_user', $user->id_user);

        return view('member.dashboard', [
            'ideas' => $user->ideas()->with('category')->withCount(['likes', 'comments'])->latest()->simplePaginate(10),
            'totalIde' => $user->ideas()->count(),
            'totalView' => $user->ideas()->sum('jumlah_view'),
            'totalLike' => Like::whereHas('idea', $milikSaya)->count(),
            'totalKomentar' => Comment::whereHas('idea', $milikSaya)->count(),
        ]);
    }
}
