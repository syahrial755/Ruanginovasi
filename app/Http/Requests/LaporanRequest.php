<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LaporanRequest extends FormRequest
{
    // Otorisasi diperiksa sebelum validasi
    public function authorize(): bool
    {
        return $this->user()->can('ajukan', $this->route('idea'));
    }

    public function rules(): array
    {
        return ['alasan' => ['required', 'string', 'max:1000']];
    }

    public function messages(): array
    {
        return [
            'alasan.required' => 'Alasan wajib diisi.',
            'alasan.max' => 'Alasan maksimal :max karakter.',
        ];
    }
}
