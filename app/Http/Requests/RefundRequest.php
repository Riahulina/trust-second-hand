<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RefundRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reason_type' => ['required', Rule::in(['not_as_described', 'damaged', 'wrong_item', 'other'])],
            'description' => ['required', 'string', 'min:20', 'max:2000'],
            // dana dikirim ke rekening ini (Virtual Account tidak bisa direfund ke sumbernya)
            'refund_bank_name' => ['required', 'string', 'max:100'],
            'refund_account_number' => ['required', 'digits_between:6,20'],
            'refund_account_holder' => ['required', 'string', 'max:255'],
            'evidence' => ['required', 'array', 'min:1', 'max:6'],
            'evidence.*' => ['file', 'mimes:jpg,jpeg,png,webp,mp4,mov', 'max:20480'],
        ];
    }

    public function messages(): array
    {
        return [
            'reason_type.required' => 'Alasan refund wajib dipilih.',
            'reason_type.in' => 'Alasan harus salah satu dari: not_as_described, damaged, wrong_item, other.',
            'description.required' => 'Jelaskan masalah barang yang Anda terima.',
            'description.min' => 'Penjelasan minimal 20 karakter.',
            'refund_bank_name.required' => 'Nama bank tujuan refund wajib diisi.',
            'refund_account_number.required' => 'Nomor rekening tujuan refund wajib diisi.',
            'refund_account_number.digits_between' => 'Nomor rekening harus 6 sampai 20 digit angka.',
            'refund_account_holder.required' => 'Nama pemilik rekening wajib diisi.',
            'evidence.required' => 'Unggah minimal 1 foto atau video bukti.',
            'evidence.max' => 'Maksimal 6 file bukti.',
            'evidence.*.mimes' => 'Bukti harus berformat JPG, PNG, WEBP, MP4, atau MOV.',
            'evidence.*.max' => 'Ukuran setiap file bukti maksimal 20 MB.',
        ];
    }
}
