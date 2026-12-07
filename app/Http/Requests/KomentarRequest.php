<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KomentarRequest extends FormRequest
{
    // Otorisasi diperiksa sebelum validasi
    public function authorize(): bool
    {
        return $this->user()->can('interaksi', $this->route('idea'));
    }

    public function rules(): array
    {
        return [
            'isi' => ['required', 'string', 'max:1000'],
            // komentar induk harus berada pada ide yang sama
            'parent_id' => ['nullable', 'integer', Rule::exists('comments', 'id_komentar')
                ->where('id_ide', $this->route('idea')->id_ide)],
        ];
    }

    public function messages(): array
    {
        return [
            'parent_id.exists' => 'Komentar yang dibalas tidak ditemukan.',
            'isi.required' => 'Komentar wajib diisi.',
            'isi.max' => 'Komentar maksimal :max karakter.',
        ];
    }
}
