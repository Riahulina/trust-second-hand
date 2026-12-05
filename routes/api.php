<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPayoutController;
use App\Http\Controllers\Admin\AdminRefundController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminTransactionController;
use App\Http\Controllers\Admin\SellerVerificationController as AdminSellerVerificationController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Buyer\AddressController;
use App\Http\Controllers\Buyer\BuyerDashboardController;
use App\Http\Controllers\Buyer\BuyerRefundController;
use App\Http\Controllers\Buyer\CartController;
use App\Http\Controllers\Buyer\CheckoutController;
use App\Http\Controllers\Buyer\OrderController;
use App\Http\Controllers\Buyer\PaymentController;
use App\Http\Controllers\Buyer\ReviewController;
use App\Http\Controllers\Buyer\TransactionController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Seller\BankAccountController;
use App\Http\Controllers\Seller\SellerDashboardController;
use App\Http\Controllers\Seller\SellerOrderController;
use App\Http\Controllers\Seller\SellerPayoutController;
use App\Http\Controllers\Seller\SellerProfileController;
use App\Http\Controllers\Seller\SellerRefundController;
use App\Http\Controllers\Seller\ShipmentController;
use App\Http\Controllers\StoreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ---------- Etalase publik (tanpa login) ----------
Route::get('categories', [CatalogController::class, 'categories']);
Route::get('products', [CatalogController::class, 'products']);
Route::get('products/{slug}', [CatalogController::class, 'show']);
Route::get('stores/{slug}', [StoreController::class, 'show']);
Route::get('stores/{slug}/reviews', [StoreController::class, 'reviews']);

// ---------- Webhook payment gateway ----------
Route::post('webhooks/xendit', [PaymentWebhookController::class, 'handle']);

// ---------- Autentikasi ----------
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
    });
});

// ---------- Semua role yang sudah login ----------
Route::middleware(['auth:sanctum', 'role:admin,seller,buyer'])->group(function () {
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::get('notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('notifications/read-all', [NotificationController::class, 'markAllRead']);
    Route::post('notifications/{id}/read', [NotificationController::class, 'markRead']);
    Route::delete('notifications/{id}', [NotificationController::class, 'destroy']);
});

// ---------- Laporan pengguna ----------
Route::middleware(['auth:sanctum', 'role:buyer,seller'])->group(function () {
    Route::post('reports', [ReportController::class, 'store'])
        ->middleware('throttle:10,60');

    Route::get('reports/mine', [ReportController::class, 'mine']);
});

// ---------- Admin ----------
Route::middleware([
    'auth:sanctum',
    'role:admin',
    \App\Http\Middleware\EnsureAdminApiOtpVerified::class,
])
    ->prefix('admin')
    ->group(function () {

        Route::get('ping', fn (Request $r) =>
            response()->json(['message' => 'Halo admin ' . $r->user()->name])
        );

        Route::get('dashboard', [AdminDashboardController::class, 'index']);

        // Verifikasi penjual
        Route::prefix('seller-verifications')->group(function () {
            Route::get('/', [AdminSellerVerificationController::class, 'index']);
            Route::get('{verification}', [AdminSellerVerificationController::class, 'show']);

            Route::get('{verification}/documents/{type}', [AdminSellerVerificationController::class, 'document'])
                ->where('type', 'id_card|selfie|extra');

            Route::post('{verification}/approve', [AdminSellerVerificationController::class, 'approve']);
            Route::post('{verification}/reject', [AdminSellerVerificationController::class, 'reject']);
            Route::post('{verification}/revision', [AdminSellerVerificationController::class, 'revision']);
        });

        // Kategori dan produk
        // CRUD kategori admin belum diaktifkan karena CategoryController belum tersedia.

        // Monitoring transaksi
        Route::get('transactions', [AdminTransactionController::class, 'index']);
        Route::get('transactions/{id}', [AdminTransactionController::class, 'show']);

        // Refund
        Route::get('refunds', [AdminRefundController::class, 'index']);
        Route::get('refunds/{id}', [AdminRefundController::class, 'show']);
        Route::get('refunds/{id}/evidence/{evidenceId}', [AdminRefundController::class, 'evidence']);
        Route::post('refunds/{id}/review', [AdminRefundController::class, 'review']);
        Route::post('refunds/{id}/approve', [AdminRefundController::class, 'approve']);
        Route::post('refunds/{id}/reject', [AdminRefundController::class, 'reject']);
        Route::post('refunds/{id}/complete', [AdminRefundController::class, 'complete']);

        // Pencairan dana penjual
        Route::get('payouts', [AdminPayoutController::class, 'index']);
        Route::get('payouts/{id}', [AdminPayoutController::class, 'show']);
        Route::post('payouts/{id}/process', [AdminPayoutController::class, 'process']);
        Route::post('payouts/{id}/mark-paid', [AdminPayoutController::class, 'markPaid']);
        Route::post('payouts/{id}/mark-failed', [AdminPayoutController::class, 'markFailed']);

        // Pengguna
        Route::get('users', [UserManagementController::class, 'index']);
        Route::get('users/{id}', [UserManagementController::class, 'show']);
        Route::post('users/{id}/activate', [UserManagementController::class, 'activate']);
        Route::post('users/{id}/deactivate', [UserManagementController::class, 'deactivate']);

        // Laporan
        Route::get('reports', [AdminReportController::class, 'index']);
        Route::get('reports/{id}', [AdminReportController::class, 'show']);
        Route::patch('reports/{id}', [AdminReportController::class, 'update']);

        // Ulasan
        Route::get('reviews', [AdminReviewController::class, 'index']);
        Route::delete('reviews/{id}', [AdminReviewController::class, 'destroy']);
    });

// ---------- Penjual ----------
Route::middleware(['auth:sanctum', 'role:seller'])
    ->prefix('seller')
    ->group(function () {

        Route::get('ping', fn (Request $r) =>
            response()->json(['message' => 'Halo penjual ' . $r->user()->name])
        );

        Route::get('dashboard', [SellerDashboardController::class, 'index']);

        Route::get('profile', [SellerProfileController::class, 'show']);
        Route::get('verification', [SellerProfileController::class, 'verification']);
        Route::post('verification', [SellerProfileController::class, 'submitVerification']);
        Route::post('store/activate', [SellerProfileController::class, 'activateStore']);
        Route::post('store/deactivate', [SellerProfileController::class, 'deactivateStore']);

        // Rekening bank dan pencairan dana
        Route::get('bank-accounts', [BankAccountController::class, 'index']);
        Route::post('bank-accounts', [BankAccountController::class, 'store']);
        Route::match(['put', 'patch'], 'bank-accounts/{id}', [BankAccountController::class, 'update']);
        Route::post('bank-accounts/{id}/primary', [BankAccountController::class, 'setPrimary']);
        Route::delete('bank-accounts/{id}', [BankAccountController::class, 'destroy']);

        Route::get('payouts', [SellerPayoutController::class, 'index']);
        Route::get('payouts/{id}', [SellerPayoutController::class, 'show']);

        // Fitur khusus penjual dengan toko aktif
        Route::middleware('seller.active')->group(function () {

            Route::get('active-ping', fn (Request $r) =>
                response()->json(['message' => 'Toko aktif, siap berjualan.'])
            );
            // Pesanan dan pengiriman
            Route::get('orders', [SellerOrderController::class, 'index']);
            Route::get('orders/{id}', [SellerOrderController::class, 'show']);
            Route::post('orders/{id}/process', [SellerOrderController::class, 'process']);
            Route::post('orders/{id}/ship', [ShipmentController::class, 'ship']);

            // Refund
            Route::get('refunds', [SellerRefundController::class, 'index']);
            Route::get('refunds/{id}', [SellerRefundController::class, 'show']);
            Route::get('refunds/{id}/evidence/{evidenceId}', [SellerRefundController::class, 'evidence']);
            Route::post('refunds/{id}/respond', [SellerRefundController::class, 'respond']);
        });
    });

// ---------- Pembeli ----------
Route::middleware(['auth:sanctum', 'role:buyer'])
    ->prefix('buyer')
    ->group(function () {

        Route::get('ping', fn (Request $r) =>
            response()->json(['message' => 'Halo pembeli ' . $r->user()->name])
        );

        Route::get('dashboard', [BuyerDashboardController::class, 'index']);

        // Alamat pengiriman
        Route::get('addresses', [AddressController::class, 'index']);
        Route::post('addresses', [AddressController::class, 'store']);
        Route::match(['put', 'patch'], 'addresses/{id}', [AddressController::class, 'update']);
        Route::delete('addresses/{id}', [AddressController::class, 'destroy']);
        Route::post('addresses/{id}/default', [AddressController::class, 'setDefault']);

        // Keranjang
        Route::get('cart', [CartController::class, 'index']);
        Route::post('cart/items', [CartController::class, 'store']);
        Route::patch('cart/items/{id}', [CartController::class, 'update']);
        Route::delete('cart/items/{id}', [CartController::class, 'destroy']);
        Route::delete('cart', [CartController::class, 'clear']);

        // Checkout dan transaksi
        Route::get('checkout/estimate', [CheckoutController::class, 'estimate']);
        Route::post('checkout', [CheckoutController::class, 'store']);
        Route::get('transactions', [TransactionController::class, 'index']);
        Route::get('transactions/{id}', [TransactionController::class, 'show']);
        Route::post('transactions/{id}/cancel', [TransactionController::class, 'cancel']);

        // Pembayaran Virtual Account
        Route::get('payment-methods', [PaymentController::class, 'banks']);
        Route::post('transactions/{id}/pay', [PaymentController::class, 'pay']);
        Route::post('transactions/{id}/simulate-payment', [PaymentController::class, 'simulate']);

        // Penerimaan, penyelesaian, dan ulasan
        Route::post('transactions/{id}/receive', [OrderController::class, 'receive']);
        Route::post('transactions/{id}/complete', [OrderController::class, 'complete']);
        Route::post('transactions/{id}/review', [ReviewController::class, 'store']);
        Route::get('reviews', [ReviewController::class, 'index']);

        // Refund
        Route::post('transactions/{id}/refund', [BuyerRefundController::class, 'store']);
        Route::get('refunds', [BuyerRefundController::class, 'index']);
        Route::get('refunds/{id}', [BuyerRefundController::class, 'show']);
        Route::get('refunds/{id}/evidence/{evidenceId}', [BuyerRefundController::class, 'evidence']);
    });
