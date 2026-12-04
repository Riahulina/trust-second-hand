<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Refund;
use App\Models\Report;
use App\Models\SellerPayout;
use App\Models\SellerProfile;
use App\Models\SellerVerification;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class AdminDashboardController extends Controller
{
    /**
     * Halaman Dashboard Admin.
     */
    public function dashboard(): View
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $revenueStatuses = [
            'paid',
            'processing',
            'shipped',
            'delivered',
            'completed',
            'refund_requested',
        ];

        $stats = [
            'users' => [
                'total' => User::count(),
                'admins' => User::where('role', 'admin')->count(),
                'sellers' => User::where('role', 'seller')->count(),
                'buyers' => User::where('role', 'buyer')->count(),
                'inactive' => User::where('is_active', false)->count(),
            ],

            'sellers' => [
                'pending_verifications' => SellerVerification::where('status', 'pending')->count(),
                'active_stores' => SellerProfile::where('is_store_active', true)->count(),
            ],

            'products' => [
                'active' => Product::where('status', 'active')->count(),
                'banned' => Product::where('status', 'banned')->count(),
            ],

            'transactions' => [
                'total' => Transaction::count(),
                'today' => Transaction::whereDate('ordered_at', today())->count(),
                'gross_sales' => (float) Transaction::whereIn('status', $revenueStatuses)->sum('total_amount'),
                'by_status' => Transaction::selectRaw('status, COUNT(*) as total')
                    ->groupBy('status')
                    ->pluck('total', 'status'),
            ],

            'refunds' => [
                'open' => Refund::whereIn('status', [
                    'requested',
                    'seller_responded',
                    'under_review',
                ])->count(),

                'awaiting_transfer' => Refund::where('status', 'approved')->count(),
            ],

            'payouts' => [
                'pending_count' => SellerPayout::where('status', 'pending')->count(),
                'pending_amount' => (float) SellerPayout::where('status', 'pending')->sum('net_amount'),
                'held_count' => SellerPayout::where('status', 'held')->count(),
            ],

            'reports' => [
                'pending' => Report::where('status', 'pending')->count(),
            ],
        ];

        return view('admin.dashboard.index', compact('stats'));
    }

    /**
     * Endpoint JSON Dashboard yang sudah tersedia.
     */
    public function index(): JsonResponse
    {
        $revenueStatuses = [
            'paid',
            'processing',
            'shipped',
            'delivered',
            'completed',
            'refund_requested',
        ];

        return response()->json([
            'users' => [
                'total' => User::count(),
                'admins' => User::where('role', 'admin')->count(),
                'sellers' => User::where('role', 'seller')->count(),
                'buyers' => User::where('role', 'buyer')->count(),
                'inactive' => User::where('is_active', false)->count(),
            ],
            'sellers' => [
                'pending_verifications' => SellerVerification::where('status', 'pending')->count(),
                'active_stores' => SellerProfile::where('is_store_active', true)->count(),
            ],
            'products' => [
                'active' => Product::where('status', 'active')->count(),
                'banned' => Product::where('status', 'banned')->count(),
            ],
            'transactions' => [
                'by_status' => Transaction::selectRaw('status, COUNT(*) as total')
                    ->groupBy('status')
                    ->pluck('total', 'status'),
                'today' => Transaction::whereDate('ordered_at', today())->count(),
                'gross_sales' => (float) Transaction::whereIn('status', $revenueStatuses)->sum('total_amount'),
            ],
            'refunds' => [
                'open' => Refund::whereIn('status', [
                    'requested',
                    'seller_responded',
                    'under_review',
                ])->count(),
                'awaiting_transfer' => Refund::where('status', 'approved')->count(),
            ],
            'payouts' => [
                'pending_count' => SellerPayout::where('status', 'pending')->count(),
                'pending_amount' => (float) SellerPayout::where('status', 'pending')->sum('net_amount'),
                'held_count' => SellerPayout::where('status', 'held')->count(),
            ],
            'reports' => [
                'pending' => Report::where('status', 'pending')->count(),
            ],
        ]);
    }
}
