<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Concerns\ResolvesSellerProfile;
use App\Http\Controllers\Controller;
use App\Models\SellerWithdrawalRequest;
use App\Services\PayoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SellerBankAccountPageController extends Controller
{
    use ResolvesSellerProfile;

    public function __construct(private PayoutService $payouts)
    {
    }

    public function index(Request $request)
    {
        $profile = $this->sellerProfile($request);

        $accounts = $profile->bankAccounts()
            ->orderByDesc('is_primary')
            ->latest('id')
            ->get();

        return view('seller.bank-accounts.daftar-rekening', compact(
            'profile',
            'accounts'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'digits_between:6,20'],
            'account_holder' => ['required', 'string', 'max:255'],
        ], [
            'bank_name.required' => 'Nama bank wajib diisi.',
            'account_number.required' => 'Nomor rekening wajib diisi.',
            'account_number.digits_between' => 'Nomor rekening harus terdiri dari 6 sampai 20 digit.',
            'account_holder.required' => 'Nama pemilik rekening wajib diisi.',
        ]);

        $profile = $this->sellerProfile($request);

        DB::transaction(function () use ($profile, $data) {
            $makePrimary = ! $profile->bankAccounts()->exists();

            if ($makePrimary) {
                $profile->bankAccounts()->update(['is_primary' => false]);
            }

            $account = $profile->bankAccounts()->create([
                ...$data,
                'is_primary' => $makePrimary,
            ]);

            if ($makePrimary) {
                $this->payouts->releaseHeld($profile, $account);
            }
        });

        return redirect()
            ->route('seller.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'digits_between:6,20'],
            'account_holder' => ['required', 'string', 'max:255'],
        ]);

        $account = $this->sellerProfile($request)
            ->bankAccounts()
            ->findOrFail($id);

        $account->update($data);

        return redirect()
            ->route('seller.bank-accounts.index')
            ->with('success', 'Informasi rekening berhasil diperbarui.');
    }

    public function setPrimary(Request $request, int $id)
    {
        $profile = $this->sellerProfile($request);

        $account = $profile->bankAccounts()->findOrFail($id);

        DB::transaction(function () use ($profile, $account) {
            $profile->bankAccounts()->update(['is_primary' => false]);

            $account->update(['is_primary' => true]);

            $this->payouts->releaseHeld($profile, $account);
        });

        return redirect()
            ->route('seller.bank-accounts.index')
            ->with('success', 'Rekening utama berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        $profile = $this->sellerProfile($request);

        $account = $profile->bankAccounts()->findOrFail($id);

        $inUse = SellerWithdrawalRequest::where('seller_bank_account_id', $account->id)
            ->whereIn('status', ['pending', 'processing'])
            ->exists();

        if ($inUse) {
            throw ValidationException::withMessages([
                'bank_account' => 'Rekening ini sedang digunakan untuk pencairan yang masih berjalan.',
            ]);
        }

        DB::transaction(function () use ($profile, $account) {
            $wasPrimary = $account->is_primary;

            $account->delete();

            if ($wasPrimary) {
                $next = $profile->bankAccounts()
                    ->latest('id')
                    ->first();

                if ($next) {
                    $next->update(['is_primary' => true]);

                    $this->payouts->releaseHeld($profile, $next);
                }
            }
        });

        return redirect()
            ->route('seller.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil dihapus.');
    }
}

