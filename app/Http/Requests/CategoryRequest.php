<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_kategori' => ['required', 'string', 'max:100',
                Rule::unique('categories', 'nama_kategori')->ignore($this->route('category'))],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'ikon' => ['nullable', 'string', 'max:50', 'regex:/^bi-[a-z0-9-]+$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah digunakan.',
            'max' => ':attribute maksimal :max karakter.',
            'regex' => 'Ikon harus berupa nama Bootstrap Icons, contoh: bi-cpu.',
        ];
    }

    public function attributes(): array
    {
        return ['nama_kategori' => 'Nama kategori', 'deskripsi' => 'Deskripsi', 'ikon' => 'Ikon'];
    }
}
