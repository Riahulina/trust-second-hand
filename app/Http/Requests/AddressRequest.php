<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $req = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'label' => [$req, 'string', 'max:50'],
            'recipient_name' => [$req, 'string', 'max:255'],
            'phone' => [$req, 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'province' => [$req, 'string', Rule::in(array_keys(config('provinces')))],
            'city' => [$req, 'string', 'max:100'],
            'district' => [$req, 'string', 'max:100'],
            'postal_code' => [$req, 'digits:5'],
            'full_address' => [$req, 'string', 'min:10', 'max:500'],
            'is_default' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'label.required' => 'Label alamat wajib diisi (contoh: Rumah).',
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon tidak valid.',
            'province.required' => 'Provinsi wajib diisi.',
            'province.in' => 'Provinsi tidak dikenal. Pilih provinsi dari daftar.',
            'city.required' => 'Kota/kabupaten wajib diisi.',
            'district.required' => 'Kecamatan wajib diisi.',
            'postal_code.digits' => 'Kode pos harus 5 digit angka.',
            'full_address.required' => 'Alamat lengkap wajib diisi.',
            'full_address.min' => 'Alamat lengkap minimal 10 karakter.',
        ];
    }
}
