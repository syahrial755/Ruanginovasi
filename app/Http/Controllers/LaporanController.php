<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaporanRequest;
use App\Models\Idea;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function store(LaporanRequest $request, Idea $idea): RedirectResponse
    {
        $id = $request->user()->id_user;

        if ($idea->reports()->where('id_user', $id)->where('status', 'pending')->exists()) {
            return back()->with('tanpa_view', true)->with('gagal', 'Laporan Anda masih ditinjau.');
        }

        DB::transaction(function () use ($request, $idea, $id) {
            $laporan = $idea->reports()->create($request->validated() + ['id_user' => $id]);

            Notification::kirimKeAdmin('laporan_baru', "Laporan baru pada ide: {$idea->judul}", $laporan->id_laporan);
        });

        return back()->with('tanpa_view', true)->with('sukses', 'Laporan terkirim.');
    }
}
