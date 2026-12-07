<?php

namespace App\Http\Controllers;

use App\Http\Requests\KolaborasiRequest;
use App\Models\Collaboration;
use App\Models\Idea;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KolaborasiController extends Controller
{
    public function index(Request $request): View
    {
        $id = $request->user()->id_user;
        $dasar = fn () => Collaboration::with(['user', 'idea.user'])->latest()->orderByDesc('id_kolaborasi');

        return view('kolaborasi.index', [
            'masuk' => $dasar()->whereHas('idea', fn ($q) => $q->where('id_user', $id))
                ->simplePaginate(10, ['*'], 'masuk'),
            'keluar' => $dasar()->where('id_user', $id)->simplePaginate(10, ['*'], 'keluar'),
        ]);
    }

    public function store(KolaborasiRequest $request, Idea $idea): RedirectResponse
    {
        $user = $request->user();

        if ($idea->collaborations()->where('id_user', $user->id_user)->where('status', 'pending')->exists()) {
            return back()->with('tanpa_view', true)->with('gagal', 'Pengajuan Anda masih menunggu jawaban.');
        }

        DB::transaction(function () use ($request, $idea, $user) {
            $kolaborasi = $idea->collaborations()->create($request->validated() + ['id_user' => $user->id_user]);

            Notification::kirim([$idea->id_user], 'kolaborasi_baru',
                "{$user->nama} mengajukan kolaborasi pada ide: {$idea->judul}", $kolaborasi->id_kolaborasi);
        });

        return back()->with('tanpa_view', true)->with('sukses', 'Pengajuan kolaborasi terkirim.');
    }

    // Hanya pemilik ide yang memutuskan, dan hanya selagi pending
    public function update(Request $request, Collaboration $collaboration): RedirectResponse
    {
        abort_unless($collaboration->idea->id_user === $request->user()->id_user, 403);

        $status = $request->validate(
            ['status' => ['required', 'in:accepted,rejected']],
            ['status.*' => 'Keputusan tidak valid.']
        )['status'];

        if ($collaboration->status !== 'pending') {
            return back()->with('gagal', 'Pengajuan ini sudah dijawab.');
        }

        DB::transaction(function () use ($collaboration, $status) {
            $collaboration->status = $status;
            $collaboration->save();

            $kata = $status === 'accepted' ? 'diterima' : 'ditolak';
            Notification::kirim([$collaboration->id_user], "kolaborasi_{$kata}",
                "Pengajuan kolaborasi Anda pada ide \"{$collaboration->idea->judul}\" {$kata}.", $collaboration->id_kolaborasi);
        });

        return back()->with('sukses', 'Keputusan disimpan.');
    }
}
