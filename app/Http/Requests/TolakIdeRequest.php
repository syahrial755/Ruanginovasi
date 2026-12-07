<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TolakIdeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // dibatasi middleware role:admin
    }

    public function rules(): array
    {
        return ['alasan' => ['required', 'string', 'max:500']];
    }

    public function messages(): array
    {
        return [
            'alasan.required' => 'Alasan penolakan wajib diisi.',
            'alasan.max' => 'Alasan maksimal :max karakter.',
        ];
    }
}
