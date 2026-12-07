<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use App\Models\Notification;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(Request $request): View
    {
        return view('notifikasi.index', [
            'daftar' => $request->user()->notifikasi()->latest()->orderByDesc('id_notif')->simplePaginate(10),
        ]);
    }

    // Menandai sudah dibaca lalu membuka data terkait
    public function buka(Request $request, Notification $notification): RedirectResponse
    {
        abort_unless($notification->id_user === $request->user()->id_user, 403);

        $notification->is_read = true;
        $notification->save();

        $tujuan = $this->tujuan($notification);

        return $tujuan
            ? redirect($tujuan)
            : back()->with('gagal', 'Data terkait sudah tidak tersedia.');
    }

    // Arti id_referensi bergantung pada tipe notifikasi
    private function tujuan(Notification $notification): ?string
    {
        $id = $notification->id_referensi;

        // pesan sudah memuat nama pengikut, cukup ditandai dibaca
        if ($notification->tipe === 'follow') {
            return route('notifikasi.index');
        }

        if (str_starts_with($notification->tipe, 'kolaborasi_')) {
            return route('kolaborasi.index');
        }

        if ($notification->tipe === 'laporan_baru') {
            return Report::find($id) ? route('admin.laporan.show', $id) : null;
        }

        $idea = Idea::find($id);

        if (! $idea || ! Gate::allows('view', $idea)) {
            return null;
        }

        return $notification->tipe === 'moderasi_ide'
            ? route('admin.moderasi.show', $idea->id_ide)
            : route('ideas.show', $idea->slug);
    }
}
