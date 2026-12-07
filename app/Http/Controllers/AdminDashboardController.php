<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use App\Models\Like;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'idePerStatus' => Idea::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'totalLike' => Like::count(),
            'totalUser' => User::count(),
        ]);
    }
}
