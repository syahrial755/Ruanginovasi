<?php

namespace App\Http\Controllers;

use App\Http\Requests\TolakIdeRequest;
use App\Models\Idea;
use App\Models\Notification;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ModerasiController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $status = array_key_exists($status, Idea::LABEL_STATUS) ? $status : 'pending';

        return view('admin.moderasi.index', [
            'status' => $status,
            'ideas' => Idea::where('status', $status)
                ->with(['user', 'category'])
                ->oldest('updated_at')
                ->simplePaginate(10)
                ->withQueryString(),
        ]);
    }

    public function show(Idea $idea): View
    {
        $idea->load(['user', 'category', 'tags'])->loadCount(['likes', 'comments']);

        return view('admin.moderasi.show', compact('idea'));
    }

    public function setujui(Idea $idea): RedirectResponse
    {
        return $this->putuskan($idea, 'published', function (Idea $idea) {
            // Follower hanya dikabari pada publikasi pertama
            $pernahTerbit = Notification::where('tipe', 'ide_disetujui')
                ->where('id_referensi', $idea->id_ide)
                ->exists();

            Notification::kirim([$idea->id_user], 'ide_disetujui',
                "Ide \"{$idea->judul}\" disetujui dan dipublikasikan.", $idea->id_ide);

            if (! $pernahTerbit) {
                Notification::kirim($idea->user->followers()->pluck('users.id_user'), 'ide_baru_diikuti',
                    "{$idea->user->nama} menerbitkan ide baru: {$idea->judul}", $idea->id_ide);
            }
        });
    }

    public function tolak(TolakIdeRequest $request, Idea $idea): RedirectResponse
    {
        $alasan = $request->validated('alasan');

        return $this->putuskan($idea, 'rejected', function (Idea $idea) use ($alasan) {
            Notification::kirim([$idea->id_user], 'ide_ditolak',
                "Ide \"{$idea->judul}\" ditolak. Alasan: {$alasan}", $idea->id_ide);
        });
    }

    // Hanya ide pending yang bisa diputuskan, dan hanya satu kali
    private function putuskan(Idea $idea, string $status, Closure $kirimNotifikasi): RedirectResponse
    {
        $berhasil = DB::transaction(function () use ($idea, $status, $kirimNotifikasi) {
            $terkunci = Idea::lockForUpdate()->findOrFail($idea->id_ide);

            if ($terkunci->status !== 'pending') {
                return false;
            }

            $terkunci->status = $status;
            $terkunci->save();
            $kirimNotifikasi($terkunci);

            return true;
        });

        return redirect()->route('admin.moderasi.index')->with(
            $berhasil ? 'sukses' : 'gagal',
            $berhasil ? 'Keputusan moderasi disimpan.' : 'Ide ini sudah dimoderasi.'
        );
    }
}
