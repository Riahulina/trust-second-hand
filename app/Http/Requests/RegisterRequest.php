<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(['buyer', 'seller'])],
            // wajib hanya jika mendaftar sebagai penjual
            'store_name' => ['required_if:role,seller', 'nullable', 'string', 'max:255'],
            'city' => ['required_if:role,seller', 'nullable', 'string', 'max:255'],
            'province' => ['required_if:role,seller', 'nullable', 'string', Rule::in(array_keys(config('provinces')))],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role hanya boleh buyer atau seller.',
            'store_name.required_if' => 'Nama toko wajib diisi untuk penjual.',
            'city.required_if' => 'Kota asal pengiriman wajib diisi untuk penjual.',
            'province.required_if' => 'Provinsi asal pengiriman wajib diisi untuk penjual.',
            'province.in' => 'Provinsi tidak dikenal. Pilih provinsi dari daftar.',
        ];
    }
}
