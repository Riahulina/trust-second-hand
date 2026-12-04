<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Concerns\ResolvesSellerProfile;
use App\Http\Controllers\Controller;
use App\Http\Resources\PayoutResource;
use App\Models\SellerPayout;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SellerPayoutController extends Controller
{
    use ResolvesSellerProfile;

    /** Daftar pencairan + ringkasan jumlah dan nominal per status. */
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate(['status' => ['nullable', 'in:held,pending,processing,paid,failed']]);
        $profileId = $this->sellerProfile($request)->id;

        $summary = SellerPayout::where('seller_profile_id', $profileId)
            ->selectRaw('status, COUNT(*) as total, SUM(net_amount) as amount')
            ->groupBy('status')
            ->get()
            ->mapWithKeys(fn ($r) => [$r->status => ['count' => (int) $r->total, 'amount' => (float) $r->amount]]);

        $payouts = SellerPayout::where('seller_profile_id', $profileId)
            ->with(['transaction', 'bankAccount'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('id')
            ->paginate(10);

        return PayoutResource::collection($payouts)->additional(['summary' => $summary]);
    }

    public function show(Request $request, int $id): PayoutResource
    {
        return new PayoutResource(
            SellerPayout::where('seller_profile_id', $this->sellerProfile($request)->id)
                ->with(['transaction', 'bankAccount'])
                ->findOrFail($id)
        );
    }
}
