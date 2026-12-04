<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Concerns\ResolvesSellerProfile;
use App\Http\Controllers\Controller;
use App\Services\PayoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\SellerWithdrawalRequest;

class BankAccountController extends Controller
{
    use ResolvesSellerProfile;

    public function __construct(private PayoutService $payouts)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $accounts = $this->sellerProfile($request)->bankAccounts()->orderByDesc('is_primary')->latest('id')->get();

        return response()->json(['bank_accounts' => $accounts]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'digits_between:6,20'],
            'account_holder' => ['required', 'string', 'max:255'],
            'is_primary' => ['sometimes', 'boolean'],
        ], [
            'bank_name.required' => 'Nama bank wajib diisi.',
            'account_number.required' => 'Nomor rekening wajib diisi.',
            'account_number.digits_between' => 'Nomor rekening harus 6 sampai 20 digit angka.',
            'account_holder.required' => 'Nama pemilik rekening wajib diisi.',
        ]);

        $profile = $this->sellerProfile($request);

        $account = DB::transaction(function () use ($profile, $data) {
            // rekening pertama otomatis menjadi rekening utama
            $makePrimary = ! $profile->bankAccounts()->exists() || ! empty($data['is_primary']);

            if ($makePrimary) {
                $profile->bankAccounts()->update(['is_primary' => false]);
            }

            $account = $profile->bankAccounts()->create($data + ['is_primary' => $makePrimary]);

            if ($makePrimary) {
                $this->payouts->releaseHeld($profile, $account);
            }

            return $account;
        });

        return response()->json(['message' => 'Rekening ditambahkan.', 'bank_account' => $account], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'bank_name' => ['sometimes', 'string', 'max:100'],
            'account_number' => ['sometimes', 'digits_between:6,20'],
            'account_holder' => ['sometimes', 'string', 'max:255'],
        ]);

        $account = $this->sellerProfile($request)->bankAccounts()->findOrFail($id);
        $account->update($data);

        return response()->json(['message' => 'Rekening diperbarui.', 'bank_account' => $account->fresh()]);
    }

    public function setPrimary(Request $request, int $id): JsonResponse
    {
        $profile = $this->sellerProfile($request);
        $account = $profile->bankAccounts()->findOrFail($id);

        DB::transaction(function () use ($profile, $account) {
            $profile->bankAccounts()->update(['is_primary' => false]);
            $account->update(['is_primary' => true]);
            $this->payouts->releaseHeld($profile, $account);
        });

        return response()->json(['message' => 'Rekening utama diperbarui.', 'bank_account' => $account->fresh()]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $profile = $this->sellerProfile($request);
        $account = $profile->bankAccounts()->findOrFail($id);

        $inUse = SellerWithdrawalRequest::where('seller_bank_account_id', $account->id)
            ->whereIn('status', ['pending', 'processing'])
            ->exists();

        if ($inUse) {
            throw ValidationException::withMessages(['bank_account' => ['Rekening ini sedang dipakai pencairan yang berjalan. Tambahkan dan jadikan rekening lain utama setelah pencairan selesai.']]);
        }

        DB::transaction(function () use ($profile, $account) {
            $wasPrimary = $account->is_primary;
            $account->delete();

            if ($wasPrimary) {
                $next = $profile->bankAccounts()->latest('id')->first();

                if ($next) {
                    $next->update(['is_primary' => true]);
                    $this->payouts->releaseHeld($profile, $next);
                }
            }
        });

        return response()->json(['message' => 'Rekening dihapus.']);
    }
}
