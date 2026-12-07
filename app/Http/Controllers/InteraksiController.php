<?php

namespace App\Http\Controllers;

use App\Http\Requests\KomentarRequest;
use App\Models\Comment;
use App\Models\Idea;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class InteraksiController extends Controller
{
    public function suka(Request $request, Idea $idea): RedirectResponse
    {
        return $this->toggle($request->user(), $idea, $idea->likes(), 'suka', 'menyukai');
    }

    public function bookmark(Request $request, Idea $idea): RedirectResponse
    {
        return $this->toggle($request->user(), $idea, $idea->bookmarks(), 'bookmark', 'menyimpan');
    }

    public function komentar(KomentarRequest $request, Idea $idea): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();

        DB::transaction(function () use ($data, $user, $idea) {
            Comment::create($data + ['id_ide' => $idea->id_ide, 'id_user' => $user->id_user]);

            // balasan dikabarkan ke penulis komentar, komentar baru ke pemilik ide
            $induk = empty($data['parent_id']) ? null : Comment::find($data['parent_id']);
            $penerima = $induk->id_user ?? $idea->id_user;

            if ($penerima !== $user->id_user) {
                Notification::kirim([$penerima], $induk ? 'balasan' : 'komentar',
                    "{$user->nama} ".($induk ? 'membalas komentar Anda pada' : 'mengomentari')." ide: {$idea->judul}",
                    $idea->id_ide);
            }
        });

        return back()->with('tanpa_view', true)->with('sukses', 'Komentar terkirim.');
    }

    public function ikuti(Request $request, User $user): RedirectResponse
    {
        $saya = $request->user();
        abort_if($user->isAdmin() || $user->id_user === $saya->id_user, 403);

        $hasil = $saya->following()->toggle($user->id_user);

        if ($hasil['attached']) {
            Notification::kirim([$user->id_user], 'follow', "{$saya->nama} mulai mengikuti Anda.", $saya->id_user);
        }

        return back()->with('tanpa_view', true);
    }

    // Klik pertama menyimpan, klik kedua membatalkan
    private function toggle(User $user, Idea $idea, HasMany $relasi, string $tipe, string $kata): RedirectResponse
    {
        Gate::authorize('interaksi', $idea);

        if (! (clone $relasi)->where('id_user', $user->id_user)->delete()) {
            $relasi->firstOrCreate(['id_user' => $user->id_user]);

            if ($idea->id_user !== $user->id_user) {
                Notification::kirim([$idea->id_user], $tipe, "{$user->nama} {$kata} ide Anda: {$idea->judul}", $idea->id_ide);
            }
        }

        return back()->with('tanpa_view', true);
    }
}
