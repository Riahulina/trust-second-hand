<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerPayout;
use App\Models\SellerWithdrawalRequest;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class SellerFinancePageController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->role === 'seller', 403);

        $profile = auth()->user()->sellerProfile
            ?? abort(404, 'Profil toko tidak ditemukan.');

        $request->validate([
            'status' => ['nullable', 'in:held,pending,processing,paid,failed'],
        ]);

        $payouts = SellerPayout::where('seller_profile_id', $profile->id)
            ->with(['transaction', 'bankAccount', 'paidBy'])
            ->withSum([
                'withdrawalItems as paid_withdrawal_amount' => function ($query) {
                    $query->whereHas('withdrawalRequest', function ($requestQuery) {
                        $requestQuery->where('status', 'paid');
                    });
                },
            ], 'amount')
            ->withSum([
                'withdrawalItems as active_withdrawal_amount' => function ($query) {
                    $query->whereHas('withdrawalRequest', function ($requestQuery) {
                        $requestQuery->whereIn('status', ['pending', 'processing']);
                    });
                },
            ], 'amount')
            ->latest('id')
            ->get();

        $summary = [
            'held' => $this->emptySummary(),
            'pending' => $this->emptySummary(),
            'processing' => $this->emptySummary(),
            'paid' => $this->emptySummary(),
            'failed' => $this->emptySummary(),
        ];

        foreach ($payouts as $payout) {
            $netAmount = (float) $payout->net_amount;
            $fee = (float) $payout->fee;
            $paidAmount = (float) ($payout->paid_withdrawal_amount ?? 0);
            $activeAmount = (float) ($payout->active_withdrawal_amount ?? 0);

            // Status untuk riwayat pendapatan mengikuti pengajuan pencairan.
            if ($activeAmount > 0) {
                $displayStatus = 'processing';
            } elseif ($paidAmount > 0) {
                $displayStatus = 'paid';
            } else {
                $displayStatus = $payout->status;
            }

            $payout->status = $displayStatus;

            // Ringkasan dana yang sudah benar-benar dialokasikan.
            if ($payout->getOriginal('status') === 'held') {
                $this->addSummary($summary['held'], $netAmount, $fee);
            } elseif ($payout->getOriginal('status') === 'pending') {
                $remainingAmount = max(0, $netAmount - $paidAmount - $activeAmount);

                if ($remainingAmount > 0) {
                    $this->addSummary($summary['pending'], $remainingAmount, 0);
                }
            }

            if ($activeAmount > 0) {
                $this->addSummary($summary['processing'], $activeAmount, 0);
            }

            if ($paidAmount > 0) {
                $this->addSummary($summary['paid'], $paidAmount, 0);
            }

            if ($payout->getOriginal('status') === 'failed') {
                $this->addSummary($summary['failed'], $netAmount, $fee);
            }
        }

        $selectedStatus = $request->input('status');

        $filteredPayouts = $payouts
            ->when($selectedStatus, function ($items) use ($selectedStatus) {
                return $items->filter(
                    fn ($payout) => $payout->status === $selectedStatus
                );
            })
            ->values();

        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage('page');
        $currentItems = $filteredPayouts
            ->slice(($currentPage - 1) * $perPage, $perPage)
            ->values();

        $paginatedPayouts = new LengthAwarePaginator(
            $currentItems,
            $filteredPayouts->count(),
            $perPage,
            $currentPage,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'pageName' => 'page',
            ]
        );

        $paginatedPayouts->withQueryString();

        // Saldo tersedia: payout pending dikurangi nominal yang masih
        // dalam pengajuan aktif atau sudah berhasil dicairkan.
        $pendingPayouts = SellerPayout::where(
            'seller_profile_id',
            $profile->id
        )
            ->where('status', 'pending')
            ->get(['id', 'net_amount']);

        $reservedAmounts = DB::table('seller_withdrawal_request_items')
            ->join(
                'seller_withdrawal_requests',
                'seller_withdrawal_requests.id',
                '=',
                'seller_withdrawal_request_items.withdrawal_request_id'
            )
            ->join(
                'seller_payouts',
                'seller_payouts.id',
                '=',
                'seller_withdrawal_request_items.seller_payout_id'
            )
            ->where('seller_payouts.seller_profile_id', $profile->id)
            ->whereIn('seller_withdrawal_requests.status', [
                'pending',
                'processing',
                'paid',
            ])
            ->selectRaw('
                seller_withdrawal_request_items.seller_payout_id,
                SUM(seller_withdrawal_request_items.amount) as reserved_amount
            ')
            ->groupBy('seller_withdrawal_request_items.seller_payout_id')
            ->pluck('reserved_amount', 'seller_payout_id');

        $availableBalance = 0;

        foreach ($pendingPayouts as $payout) {
            $availableBalance += max(
                0,
                (float) $payout->net_amount
                    - (float) ($reservedAmounts[$payout->id] ?? 0)
            );
        }

        $withdrawalRequests = SellerWithdrawalRequest::where(
            'seller_profile_id',
            $profile->id
        )
            ->latest('id')
            ->paginate(10, ['*'], 'withdrawal_page');
            $totalFee = (float) $payouts->sum('fee');

        return view('seller.finance.keuangan-pencairan', [
            'profile' => $profile,
            'payouts' => $paginatedPayouts,
            'withdrawalRequests' => $withdrawalRequests,
            'availableBalance' => $availableBalance,
            'summary' => $summary,
            'primaryBankAccount' => $profile->primaryBankAccount,
            'selectedStatus' => $selectedStatus,
            'totalFee' => $totalFee,
        ]);
    }

    private function emptySummary(): array
    {
        return [
            'count' => 0,
            'amount' => 0,
            'net_amount' => 0,
            'fee' => 0,
        ];
    }

    private function addSummary(
        array &$summary,
        float $amount,
        float $fee
    ): void {
        $summary['count']++;
        $summary['amount'] += $amount;
        $summary['net_amount'] += $amount;
        $summary['fee'] += $fee;
    }
}