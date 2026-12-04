<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerBankAccount;
use App\Models\SellerPayout;
use App\Models\SellerWithdrawalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SellerWithdrawalRequestController extends Controller
{
    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'seller', 403);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        $profile = auth()->user()->sellerProfile
            ?? abort(404, 'Profil toko tidak ditemukan.');

        $requestedCents = (int) round((float) $validated['amount'] * 100);

        DB::transaction(function () use ($profile, $requestedCents) {
            $bank = SellerBankAccount::where('seller_profile_id', $profile->id)
                ->where('is_primary', true)
                ->lockForUpdate()
                ->first();

            if (!$bank) {
                throw ValidationException::withMessages([
                    'amount' => 'Tambahkan rekening utama sebelum mengajukan pencairan.',
                ]);
            }

            // Kunci payout agar dua pengajuan bersamaan tidak memakai saldo yang sama.
            $payouts = SellerPayout::where('seller_profile_id', $profile->id)
                ->where('status', 'pending')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $availableByPayout = [];
            $totalAvailableCents = 0;

            foreach ($payouts as $payout) {
                $reservedCents = (int) round(
                    (float) DB::table('seller_withdrawal_request_items')
                        ->join(
                            'seller_withdrawal_requests',
                            'seller_withdrawal_requests.id',
                            '=',
                            'seller_withdrawal_request_items.withdrawal_request_id'
                        )
                        ->where('seller_withdrawal_request_items.seller_payout_id', $payout->id)
                        ->whereIn('seller_withdrawal_requests.status', [
                            'pending',
                            'processing',
                            'paid',
                        ])
                        ->sum('seller_withdrawal_request_items.amount') * 100
                );

                $payoutCents = (int) round((float) $payout->net_amount * 100);
                $availableCents = max(0, $payoutCents - $reservedCents);

                if ($availableCents > 0) {
                    $availableByPayout[$payout->id] = $availableCents;
                    $totalAvailableCents += $availableCents;
                }
            }

            if ($requestedCents > $totalAvailableCents) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal pengajuan melebihi saldo yang tersedia.',
                ]);
            }

            $withdrawal = SellerWithdrawalRequest::create([
                'seller_profile_id' => $profile->id,
                'seller_bank_account_id' => $bank->id,
                'bank_name' => $bank->bank_name,
                'account_number' => $bank->account_number,
                'account_holder' => $bank->account_holder,
                'amount' => $requestedCents / 100,
                'status' => 'pending',
            ]);

            $remainingCents = $requestedCents;

            foreach ($availableByPayout as $payoutId => $availableCents) {
                if ($remainingCents <= 0) {
                    break;
                }

                $allocatedCents = min($remainingCents, $availableCents);

                $withdrawal->items()->create([
                    'seller_payout_id' => $payoutId,
                    'amount' => $allocatedCents / 100,
                ]);

                $remainingCents -= $allocatedCents;
            }
        });

        return redirect()
            ->route('seller.payouts.index')
            ->with('success', 'Pengajuan pencairan berhasil dikirim.');
    }
}