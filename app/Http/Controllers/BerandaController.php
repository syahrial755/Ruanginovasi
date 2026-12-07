<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(Request $request): View
    {
        $kataKunci = $request->string('q')->trim()->toString();
        $kategori = $request->string('kategori')->toString();

        $ideas = Idea::published()
            ->with(['user', 'category', 'tags'])
            ->withCount(['likes', 'comments'])
            ->when($kataKunci !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('judul', 'like', "%{$kataKunci}%")
                ->orWhere('deskripsi', 'like', "%{$kataKunci}%")
                ->orWhereHas('tags', fn ($tag) => $tag->where('nama_tag', 'like', "%{$kataKunci}%"))))
            ->when($kategori !== '', fn ($query) => $query->whereHas('category', fn ($c) => $c->where('slug', $kategori)))
            ->latest()
            ->simplePaginate(9)
            ->withQueryString();

        return view('beranda', [
            'ideas' => $ideas,
            'categories' => Category::orderBy('nama_kategori')->get(),
            'kataKunci' => $kataKunci,
            'kategori' => $kategori,
        ]);
    }
}
