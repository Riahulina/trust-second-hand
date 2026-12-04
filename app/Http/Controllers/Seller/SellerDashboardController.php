<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Concerns\ResolvesSellerProfile;
use App\Http\Controllers\Controller;
use App\Models\SellerPayout;
use App\Models\SellerVerification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SellerDashboardController extends Controller
{
    use ResolvesSellerProfile;

    public function index(Request $request): JsonResponse
    {
        $profile = $this->sellerProfile($request);

        $orders = $profile->transactions()
            ->where('status', '!=', 'pending_payment')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $products = $profile->products()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        $payouts = SellerPayout::where('seller_profile_id', $profile->id)
            ->selectRaw('status, SUM(net_amount) as amount')
            ->groupBy('status')
            ->pluck('amount', 'status')
            ->map(fn ($v) => (float) $v);

        return response()->json([
            'store' => [
                'name' => $profile->store_name,
                'is_active' => (bool) $profile->is_store_active,
                'rating_average' => (float) $profile->rating_average,
                'rating_count' => $profile->rating_count,
                'verification_status' => $profile->verifications()->latest('id')->value('status') ?? 'not_submitted',
            ],
            'orders_by_status' => $orders,
            'orders_need_action' => (int) ($orders['paid'] ?? 0) + (int) ($orders['processing'] ?? 0),
            'products_by_status' => $products,
            'payouts_amount_by_status' => $payouts,
        ]);
    }
}
