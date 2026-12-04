<?php

namespace App\Services;

use App\Models\SellerBankAccount;
use App\Models\SellerPayout;
use App\Models\SellerProfile;
use App\Models\Transaction;

class PayoutService
{
    /**
     * Membuat antrean pencairan untuk transaksi yang selesai.
     *
     * Komisi marketplace dihitung 2% dari subtotal barang.
     * Tidak ada ongkir maupun biaya admin tambahan.
     */
    public function createForTransaction(Transaction $tx, float $deduction = 0): ?SellerPayout
    {
        $existing = SellerPayout::where('transaction_id', $tx->id)->first();

        if ($existing) {
            return $existing;
        }

        // Nilai barang setelah dikurangi potongan refund jika ada.
        $gross = max(0, (float) $tx->subtotal - $deduction);

        if ($gross <= 0) {
            return null;
        }

        // Komisi marketplace hanya dihitung dari nilai barang.
        $fee = round(
            $gross * (float) config('marketplace.commission_percent') / 100,
            2
        );

        // Hak bersih penjual setelah dipotong komisi marketplace.
        $net = max(0, $gross - $fee);

        // Mengambil rekening bank utama milik penjual.
        $bank = SellerBankAccount::where('seller_profile_id', $tx->seller_profile_id)
            ->where('is_primary', true)
            ->first();

        return SellerPayout::create([
            'seller_profile_id' => $tx->seller_profile_id,
            'transaction_id' => $tx->id,
            'seller_bank_account_id' => $bank?->id,
            'amount' => $gross,
            'fee' => $fee,
            'net_amount' => $net,
            'status' => $bank ? 'pending' : 'held',
            'note' => $bank
                ? null
                : 'Menunggu penjual mengisi rekening bank utama.',
        ]);
    }

    /**
     * Melepaskan pencairan yang tertahan setelah penjual
     * menetapkan rekening bank utama.
     */
    public function releaseHeld(SellerProfile $profile, SellerBankAccount $bank): int
    {
        return SellerPayout::where('seller_profile_id', $profile->id)
            ->where('status', 'held')
            ->update([
                'status' => 'pending',
                'seller_bank_account_id' => $bank->id,
                'note' => null,
            ]);
    }
}