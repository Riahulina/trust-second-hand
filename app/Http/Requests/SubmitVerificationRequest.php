<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class SubmitVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'identity_number' => ['required', 'digits:16'],
            'id_card' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
            'selfie' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
            'extra_document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $nik = $this->input('identity_number');

            if (!$nik || !preg_match('/^\d{16}$/', $nik)) {
                return;
            }

            $profileId = $this->user()?->sellerProfile?->id;

            $exists = DB::table('seller_verifications')
                ->where('identity_number_hash', hash('sha256', $nik))
                ->whereIn('status', ['pending', 'approved'])
                ->where('seller_profile_id', '!=', $profileId)
                ->exists();

            if ($exists) {
                $validator->errors()->add(
                    'identity_number',
                    'Nomor identitas ini sudah digunakan penjual lain.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'identity_number.required' => 'Nomor identitas wajib diisi.',
            'identity_number.digits' => 'Nomor identitas (NIK) harus 16 digit angka.',
            'id_card.required' => 'Foto KTP wajib diunggah.',
            'id_card.image' => 'Foto KTP harus berupa gambar.',
            'id_card.mimes' => 'Foto KTP harus berformat JPG atau PNG.',
            'id_card.max' => 'Ukuran foto KTP maksimal 4 MB.',
            'selfie.max' => 'Ukuran foto selfie maksimal 4 MB.',
            'extra_document.max' => 'Ukuran dokumen tambahan maksimal 4 MB.',
        ];
    }
}