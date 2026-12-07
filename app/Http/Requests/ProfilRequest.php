<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // selalu mengubah akun sendiri
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash:ascii', 'max:50',
                Rule::unique('users', 'username')->ignore($this->user())],
            'email' => ['required', 'string', 'email', 'max:150',
                Rule::unique('users', 'email')->ignore($this->user())],
            'bio' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            // kata sandi lama wajib hanya jika ingin menggantinya
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'max:72', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'unique' => ':attribute sudah digunakan.',
            'min' => ':attribute minimal :min karakter.',
            'max' => ':attribute maksimal :max karakter.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'image' => 'File harus berupa gambar.',
            'mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'uploaded' => 'Foto gagal diunggah. Periksa ukuran file.',
            'alpha_dash' => ':attribute hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'current_password.required_with' => 'Isi kata sandi saat ini untuk menggantinya.',
            'current_password' => 'Kata sandi saat ini salah.',
        ];
    }

    public function attributes(): array
    {
        return ['nama' => 'Nama', 'username' => 'Username', 'email' => 'Email', 'bio' => 'Bio', 'password' => 'Kata sandi baru'];
    }
}
