<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class IdeaRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Sequence Diagram: otorisasi diperiksa sebelum validasi
        $idea = $this->route('idea');

        return ! $idea || $this->user()->can('update', $idea);
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:10000'],
            'id_kategori' => ['required', 'integer', 'exists:categories,id_kategori'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gambar_url' => ['nullable', 'url:http,https', 'max:255'],
            'tags' => ['nullable', 'string', 'max:255', function (string $atribut, mixed $nilai, Closure $gagal) {
                foreach (explode(',', (string) $nilai) as $tag) {
                    if (mb_strlen(trim($tag)) > 50) {
                        $gagal('Setiap tag maksimal 50 karakter.');

                        return;
                    }
                }
            }],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'exists' => 'Kategori tidak ditemukan.',
            'image' => 'File harus berupa gambar.',
            'mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'uploaded' => 'Gambar gagal diunggah. Periksa ukuran file.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'url' => 'Tautan gambar harus diawali http:// atau https://.',
            'max' => ':attribute maksimal :max karakter.',
        ];
    }

    public function attributes(): array
    {
        return ['judul' => 'Judul', 'deskripsi' => 'Deskripsi', 'id_kategori' => 'Kategori', 'tags' => 'Tag', 'gambar_url' => 'Tautan gambar'];
    }

    // Mengubah "web, AI, web" menjadi ['web', 'AI']
    public function daftarTag(): array
    {
        return collect(explode(',', (string) $this->validated('tags')))
            ->map(fn ($tag) => trim($tag))
            ->filter(fn ($tag) => $tag !== '')
            ->unique(fn ($tag) => mb_strtolower($tag))
            ->values()
            ->all();
    }
}
