<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerPayout;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerDashboardPageController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isSeller(), 403);

        $profile = $request->user()->sellerProfile;

        abort_if(!$profile, 404, 'Profil toko tidak ditemukan.');

        // Statistik produk milik penjual.
        $products = $profile->products();

        $productStatistics = [
            'total' => (clone $products)->count(),
            'active' => (clone $products)->where('status', 'active')->count(),
            'draft' => (clone $products)->where('status', 'draft')->count(),
            'inactive' => (clone $products)->where('status', 'inactive')->count(),
            'banned' => (clone $products)->where('status', 'banned')->count(),
        ];

        // Statistik pesanan toko.
        $orders = $profile->transactions()
            ->where('status', '!=', 'pending_payment')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $ordersNeedAction = (int) ($orders['paid'] ?? 0)
            + (int) ($orders['processing'] ?? 0);

        // Ringkasan pencairan dana.
        $payouts = SellerPayout::where('seller_profile_id', $profile->id)
            ->selectRaw('status, SUM(net_amount) as amount')
            ->groupBy('status')
            ->pluck('amount', 'status');

        // Status verifikasi identitas terakhir.
        $verificationStatus = $profile->verifications()
            ->latest('id')
            ->value('status') ?? 'not_submitted';

        // Lima produk terakhir.
        $latestProducts = $profile->products()
            ->with(['category', 'primaryImage'])
            ->latest()
            ->take(5)
            ->get();

        return view('seller.dashboard.index', compact(
            'profile',
            'productStatistics',
            'orders',
            'ordersNeedAction',
            'payouts',
            'verificationStatus',
            'latestProducts'
        ));
    }
}