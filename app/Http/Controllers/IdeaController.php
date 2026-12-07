<?php

namespace App\Http\Controllers;

use App\Http\Requests\IdeaRequest;
use App\Models\Category;
use App\Models\Idea;
use App\Models\Notification;
use App\Models\Tag;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class IdeaController extends Controller
{
    public function show(Idea $idea): View
    {
        Gate::authorize('view', $idea);

        // kembali dari like/komentar tidak dihitung sebagai view baru
        if ($idea->status === 'published' && ! session()->hasAny(['tanpa_view', 'errors'])) {
            // jumlah view bertambah tanpa mengubah updated_at
            Idea::withoutTimestamps(fn () => $idea->increment('jumlah_view'));
        }

        $idea->load(['user', 'category', 'tags'])->loadCount(['likes', 'comments']);

        $user = auth()->user();
        $punya = fn ($relasi) => $user && $relasi->where('id_user', $user->id_user)->exists();

        return view('ide.detail', [
            'idea' => $idea,
            'komentar' => $idea->comments()->with('user')->oldest()->orderBy('id_komentar')->get()
                ->groupBy(fn ($k) => $k->parent_id ?? 0),
            'disukai' => $punya($idea->likes()),
            'disimpan' => $punya($idea->bookmarks()),
            'diikuti' => $user && $user->following()->whereKey($idea->id_user)->exists(),
            'menungguKolaborasi' => $punya($idea->collaborations()->where('status', 'pending')),
            'menungguLaporan' => $punya($idea->reports()->where('status', 'pending')),
        ]);
    }

    public function create(): View
    {
        return $this->formulir(new Idea);
    }

    public function store(IdeaRequest $request): RedirectResponse
    {
        $idea = $this->simpan($request, new Idea);

        return redirect()->route('ideas.show', $idea->slug)
            ->with('sukses', 'Ide berhasil diunggah dan menunggu moderasi.');
    }

    public function edit(Idea $idea): View
    {
        Gate::authorize('update', $idea);

        return $this->formulir($idea->load('tags'));
    }

    public function update(IdeaRequest $request, Idea $idea): RedirectResponse
    {
        Gate::authorize('update', $idea);
        $this->simpan($request, $idea);

        return redirect()->route('ideas.show', $idea->slug)
            ->with('sukses', 'Perubahan disimpan dan menunggu moderasi ulang.');
    }

    public function destroy(Idea $idea): RedirectResponse
    {
        Gate::authorize('delete', $idea);

        $gambar = $idea->gambarLokal() ? $idea->gambar : null;
        $idea->delete();

        if ($gambar) {
            Storage::disk('public')->delete($gambar);
        }

        return redirect()->route('member.dashboard')->with('sukses', 'Ide dihapus.');
    }

    private function formulir(Idea $idea): View
    {
        return view('ide.form', [
            'idea' => $idea,
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    // Urutan Sequence Diagram: ide, tag, relasi tag, lalu notifikasi admin dalam satu transaksi
    private function simpan(IdeaRequest $request, Idea $idea): Idea
    {
        $data = $request->safe()->only(['judul', 'deskripsi', 'id_kategori']);
        $gambarLama = $idea->gambarLokal() ? $idea->gambar : null;
        $gambarBaru = $request->file('gambar')?->store('ide', 'public');
        // file yang diunggah didahulukan, jika tidak ada pakai tautan
        $gambarDipakai = $gambarBaru ?? ($request->filled('gambar_url') ? $request->validated('gambar_url') : null);

        try {
            DB::transaction(function () use ($request, $idea, $data, $gambarDipakai) {
                $baru = ! $idea->exists;
                $idea->fill($data);

                if ($baru) {
                    $idea->id_user = $request->user()->id_user;
                    $idea->slug = Slug::unik(Idea::class, $data['judul']);
                }

                if ($gambarDipakai) {
                    $idea->gambar = $gambarDipakai;
                }

                $idea->status = 'pending';
                $idea->save();

                $idTag = array_map(
                    fn ($nama) => Tag::firstOrCreate(['nama_tag' => $nama])->id_tag,
                    $request->daftarTag()
                );
                $idea->tags()->sync($idTag);

                Notification::kirimKeAdmin(
                    'moderasi_ide',
                    ($baru ? 'Ide baru' : 'Ide diperbarui').' menunggu moderasi: '.$idea->judul,
                    $idea->id_ide
                );
            });
        } catch (Throwable $e) {
            if ($gambarBaru) {
                Storage::disk('public')->delete($gambarBaru);
            }

            throw $e;
        }

        if ($gambarDipakai && $gambarLama && $gambarDipakai !== $gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        return $idea;
    }
}
