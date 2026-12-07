<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.kategori.index', [
            'categories' => Category::withCount('ideas')->orderBy('nama_kategori')->simplePaginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.kategori.form', ['category' => new Category]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $category = new Category($data);
        $category->slug = Slug::unik(Category::class, $data['nama_kategori']);
        $category->save();

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.kategori.form', ['category' => $category]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $category->fill($data);
        $category->slug = Slug::unik(Category::class, $data['nama_kategori'], $category);
        $category->save();

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->ideas()->exists()) {
            return back()->with('gagal', 'Kategori masih dipakai ide dan tidak bisa dihapus.');
        }

        $category->delete();

        return back()->with('sukses', 'Kategori dihapus.');
    }
}
