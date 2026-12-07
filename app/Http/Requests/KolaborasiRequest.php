<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KolaborasiRequest extends FormRequest
{
    // Otorisasi diperiksa sebelum validasi
    public function authorize(): bool
    {
        return $this->user()->can('ajukan', $this->route('idea'));
    }

    public function rules(): array
    {
        return ['pesan' => ['required', 'string', 'max:1000']];
    }

    public function messages(): array
    {
        return [
            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.max' => 'Pesan maksimal :max karakter.',
        ];
    }
}
