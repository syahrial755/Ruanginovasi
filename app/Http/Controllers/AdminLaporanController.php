<?php

namespace App\Http\Controllers;

use App\Http\Requests\TolakIdeRequest;
use App\Models\Notification;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminLaporanController extends Controller
{
    public function index(): View
    {
        return view('admin.laporan.index', [
            // laporan pending tampil paling atas
            'reports' => Report::with(['user', 'idea'])
                ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
                ->latest()
                ->simplePaginate(10),
        ]);
    }

    public function show(Report $report): View
    {
        $report->load('user');
        $idea = $report->idea->load(['user', 'category', 'tags'])->loadCount(['likes', 'comments']);

        return view('admin.laporan.show', compact('report', 'idea'));
    }

    // Ide ditolak, semua laporan pending pada ide itu selesai
    public function terbukti(TolakIdeRequest $request, Report $report): RedirectResponse
    {
        if ($report->status !== 'pending') {
            return $this->sudahDitangani();
        }

        $alasan = $request->validated('alasan');

        DB::transaction(function () use ($report, $alasan) {
            $idea = $report->idea;
            $idea->status = 'rejected';
            $idea->save();

            $pending = $idea->reports()->where('status', 'pending');
            $pelapor = (clone $pending)->pluck('id_user')->unique();
            $pending->update(['status' => 'resolved']);

            Notification::kirim([$idea->id_user], 'ide_ditolak',
                "Ide \"{$idea->judul}\" ditolak setelah ada laporan. Alasan: {$alasan}", $idea->id_ide);
            Notification::kirim($pelapor, 'laporan_selesai',
                "Laporan Anda pada ide \"{$idea->judul}\" terbukti dan telah ditindaklanjuti.", $idea->id_ide);
        });

        return redirect()->route('admin.laporan.index')->with('sukses', 'Ide ditolak dan laporan diselesaikan.');
    }

    public function abaikan(Report $report): RedirectResponse
    {
        if ($report->status !== 'pending') {
            return $this->sudahDitangani();
        }

        DB::transaction(function () use ($report) {
            $report->status = 'dismissed';
            $report->save();

            Notification::kirim([$report->id_user], 'laporan_selesai',
                "Laporan Anda pada ide \"{$report->idea->judul}\" ditinjau dan tidak terbukti.", $report->id_ide);
        });

        return redirect()->route('admin.laporan.index')->with('sukses', 'Laporan diabaikan.');
    }

    private function sudahDitangani(): RedirectResponse
    {
        return redirect()->route('admin.laporan.index')->with('gagal', 'Laporan ini sudah ditangani.');
    }
}
