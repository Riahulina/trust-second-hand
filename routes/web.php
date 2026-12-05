<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserEncryptionKeyController;

// =====================================================
// ADMIN CONTROLLERS
// =====================================================
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserPageController;
use App\Http\Controllers\Admin\AdminSellerVerificationPageController;
use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\AdminCategoryPageController;
use App\Http\Controllers\Admin\AdminProductPageController;
use App\Http\Controllers\Admin\AdminTransactionPageController;
use App\Http\Controllers\Admin\AdminPaymentPageController;
use App\Http\Controllers\Admin\AdminPayoutPageController;
use App\Http\Controllers\Admin\AdminShipmentPageController;
use App\Http\Controllers\Admin\AdminRefundPageController;
use App\Http\Controllers\Admin\AdminReportPageController;
use App\Http\Controllers\Admin\AdminNotificationPageController;
use App\Http\Controllers\Admin\AdminActivityLogPageController;

// =====================================================
// BUYER CONTROLLERS
// =====================================================
use App\Http\Controllers\Buyer\BuyerCartPageController;
use App\Http\Controllers\Buyer\BuyerCheckoutPageController;
use App\Http\Controllers\Buyer\BuyerPaymentPageController;
use App\Http\Controllers\Buyer\BuyerHomePageController;
use App\Http\Controllers\Buyer\BuyerProductPageController;
use App\Http\Controllers\Buyer\BuyerOrdersPageController;
use App\Http\Controllers\Buyer\BuyerProfilePageController;

// =====================================================
// SELLER CONTROLLERS
// =====================================================
use App\Http\Controllers\Seller\SellerDashboardPageController;
use App\Http\Controllers\Seller\SellerProductPageController;
use App\Http\Controllers\Seller\SellerStorePageController;
use App\Http\Controllers\Seller\SellerFinancePageController;
use App\Http\Controllers\Seller\SellerBankAccountPageController;
use App\Http\Controllers\Seller\SellerVerificationPageController;
use App\Http\Controllers\Seller\SellerOrdersPageController;
use App\Http\Controllers\Seller\SellerShipmentsPageController;
use App\Http\Controllers\Seller\SellerWithdrawalRequestController;

// =====================================================
// HALAMAN UTAMA
// =====================================================

Route::get('/', function () {
    return view('landing');
})->name('landing');

// =====================================================
// DASHBOARD UMUM
// =====================================================

Route::get('/dashboard', [SellerDashboardPageController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// =====================================================
// PROFIL PENGGUNA
// =====================================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// =====================================================
// HALAMAN ADMIN
// Seluruh halaman admin wajib melewati verifikasi OTP.
// =====================================================

Route::middleware([
    'auth',
    'verified',
    'role:admin',
    \App\Http\Middleware\EnsureAdminOtpVerified::class,
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/', function () {
            abort_unless(auth()->user()?->isAdmin(), 403);

            return redirect()->route('admin.dashboard');
        });

        Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])
            ->name('dashboard');

        // Pengaturan Akun Admin
        Route::get('/account', [AdminAccountController::class, 'edit'])
            ->name('account.edit');

        Route::patch('/account/profile', [AdminAccountController::class, 'updateProfile'])
            ->name('account.profile.update');

        Route::put('/account/password', [AdminAccountController::class, 'updatePassword'])
            ->name('account.password.update');

        Route::post('/account/face/reset', [AdminAccountController::class, 'resetFace'])
            ->name('account.face.reset');

        Route::post('/account/bank-accounts', [AdminAccountController::class, 'storeBankAccount'])
            ->name('account.bank-accounts.store');

        Route::put('/account/bank-accounts/{id}', [AdminAccountController::class, 'updateBankAccount'])
            ->whereNumber('id')
            ->name('account.bank-accounts.update');

        Route::patch('/account/bank-accounts/{id}/toggle', [AdminAccountController::class, 'toggleBankAccount'])
            ->whereNumber('id')
            ->name('account.bank-accounts.toggle');

        // Manajemen Pengguna
        Route::get('/users', [AdminUserPageController::class, 'index'])
            ->name('users.index');

        Route::get('/users/{id}', [AdminUserPageController::class, 'show'])
            ->whereNumber('id')
            ->name('users.show');

        Route::patch('/users/{id}/deactivate', [AdminUserPageController::class, 'deactivate'])
            ->whereNumber('id')
            ->name('users.deactivate');

        Route::patch('/users/{id}/activate', [AdminUserPageController::class, 'activate'])
            ->whereNumber('id')
            ->name('users.activate');

        // Verifikasi Penjual
        Route::get('/seller-verifications', [AdminSellerVerificationPageController::class, 'index'])
            ->name('seller-verifications.index');

        Route::get('/seller-verifications/{verification}', [AdminSellerVerificationPageController::class, 'show'])
            ->name('seller-verifications.show');

        Route::get('/seller-verifications/{verification}/documents/{type}', [AdminSellerVerificationPageController::class, 'document'])
            ->where('type', 'id_card|selfie|extra')
            ->name('seller-verifications.document');

        Route::patch('/seller-verifications/{verification}/approve', [AdminSellerVerificationPageController::class, 'approve'])
            ->name('seller-verifications.approve');

        Route::patch('/seller-verifications/{verification}/reject', [AdminSellerVerificationPageController::class, 'reject'])
            ->name('seller-verifications.reject');

        Route::patch('/seller-verifications/{verification}/revision', [AdminSellerVerificationPageController::class, 'revision'])
            ->name('seller-verifications.revision');

        // Manajemen Kategori
        Route::get('/categories', [AdminCategoryPageController::class, 'index'])
            ->name('categories.index');

        Route::post('/categories', [AdminCategoryPageController::class, 'store'])
            ->name('categories.store');

        Route::patch('/categories/{category}', [AdminCategoryPageController::class, 'update'])
            ->name('categories.update');

        Route::patch('/categories/{category}/toggle', [AdminCategoryPageController::class, 'toggle'])
            ->name('categories.toggle');

        Route::delete('/categories/{category}', [AdminCategoryPageController::class, 'destroy'])
            ->name('categories.destroy');

        // Manajemen Produk
        Route::get('/products', [AdminProductPageController::class, 'index'])
            ->name('products.index');

        Route::get('/products/{product}', [AdminProductPageController::class, 'show'])
            ->name('products.show');

        Route::patch('/products/{product}/status', [AdminProductPageController::class, 'updateStatus'])
            ->name('products.status');

        // Monitoring Transaksi
        Route::get('/transactions', [AdminTransactionPageController::class, 'index'])
            ->name('transactions.index');

        Route::get('/transactions/{transaction}', [AdminTransactionPageController::class, 'show'])
            ->name('transactions.show');

        Route::post('/transactions/{transaction}/complete', [AdminTransactionPageController::class, 'complete'])
            ->whereNumber('transaction')
            ->name('transactions.complete');

        // Monitoring Pengiriman Admin
        Route::get('/shipments', [AdminShipmentPageController::class, 'index'])
            ->name('shipments.index');

        // Monitoring Pembayaran
        Route::get('/payments', [AdminPaymentPageController::class, 'index'])
            ->name('payments.index');

        Route::post('/payments/{payment}/verify', [AdminPaymentPageController::class, 'verify'])
            ->whereNumber('payment')
            ->name('payments.verify');

        // Manajemen Pencairan Dana
        Route::get('/payouts', [AdminPayoutPageController::class, 'index'])
            ->name('payouts.index');

        Route::post('/payouts/{id}/process', [AdminPayoutPageController::class, 'process'])
            ->whereNumber('id')
            ->name('payouts.process');

        Route::post('/payouts/{id}/mark-paid', [AdminPayoutPageController::class, 'markPaid'])
            ->whereNumber('id')
            ->name('payouts.mark-paid');

        Route::post('/payouts/{id}/mark-failed', [AdminPayoutPageController::class, 'markFailed'])
            ->whereNumber('id')
            ->name('payouts.mark-failed');

        // Manajemen Refund
        Route::get('/refunds', [AdminRefundPageController::class, 'index'])
            ->name('refunds.index');

        Route::get('/refunds/{id}', [AdminRefundPageController::class, 'show'])
            ->whereNumber('id')
            ->name('refunds.show');

        Route::get('/refunds/{id}/evidence/{evidenceId}', [AdminRefundPageController::class, 'evidence'])
            ->whereNumber('id')
            ->whereNumber('evidenceId')
            ->name('refunds.evidence');

        Route::post('/refunds/{id}/review', [AdminRefundPageController::class, 'review'])
            ->whereNumber('id')
            ->name('refunds.review');

        Route::post('/refunds/{id}/approve', [AdminRefundPageController::class, 'approve'])
            ->whereNumber('id')
            ->name('refunds.approve');

        Route::post('/refunds/{id}/reject', [AdminRefundPageController::class, 'reject'])
            ->whereNumber('id')
            ->name('refunds.reject');

        Route::post('/refunds/{id}/complete', [AdminRefundPageController::class, 'complete'])
            ->whereNumber('id')
            ->name('refunds.complete');

        // Manajemen Laporan
        Route::get('/reports', [AdminReportPageController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/{id}', [AdminReportPageController::class, 'show'])
            ->whereNumber('id')
            ->name('reports.show');

        Route::patch('/reports/{id}', [AdminReportPageController::class, 'update'])
            ->name('reports.update');

        // Notifikasi Admin
        Route::get('/notifications', [AdminNotificationPageController::class, 'index'])
            ->name('notifications.index');

        Route::patch('/notifications/{id}/read', [AdminNotificationPageController::class, 'markRead'])
            ->name('notifications.read');

        Route::patch('/notifications/read-all', [AdminNotificationPageController::class, 'markAllRead'])
            ->name('notifications.read-all');

        Route::delete('/notifications/{id}', [AdminNotificationPageController::class, 'destroy'])
            ->name('notifications.destroy');

        // Activity Log
        Route::get('/activity-logs', [AdminActivityLogPageController::class, 'index'])
            ->name('activity-logs.index');

    });

// =====================================================
// HALAMAN PEMBELI
// =====================================================

Route::match(
    ['GET', 'POST'],
    '/qris/scan/{payment}',
    [BuyerPaymentPageController::class, 'scanQris']
)
    ->whereNumber('payment')
    ->middleware('signed')
    ->name('qris.scan');

Route::middleware(['auth', 'verified'])
    ->prefix('buyer')
    ->name('buyer.')
    ->group(function () {

        // Beranda Pembeli
        Route::get('/', [BuyerHomePageController::class, 'index'])
            ->name('home');

        Route::get('/beranda', [BuyerHomePageController::class, 'index'])
            ->name('beranda');

        // Detail Produk Pembeli
        Route::get('/products/{product}', [BuyerProductPageController::class, 'show'])
            ->whereNumber('product')
            ->name('products.show');

        // Chat Pembeli
        Route::get('/chats', [\App\Http\Controllers\ProductChatController::class, 'buyerIndex'])
            ->name('chats.index');

        Route::post('/products/{product}/chat', [\App\Http\Controllers\ProductChatController::class, 'start'])
            ->whereNumber('product')
            ->name('chats.start');

        // Enkripsi Chat Pembeli
        Route::post('/encryption-key', [UserEncryptionKeyController::class, 'store'])
            ->name('encryption-key.store');

        Route::get('/chats/{chat}/encryption-key', [UserEncryptionKeyController::class, 'show'])
            ->whereNumber('chat')
            ->name('chats.encryption-key');

        // Detail dan Pengiriman Pesan Chat Pembeli
        Route::get('/chats/{chat}', [\App\Http\Controllers\ProductChatController::class, 'buyerShow'])
            ->whereNumber('chat')
            ->name('chats.show');

        Route::post('/chats/{chat}/messages', [\App\Http\Controllers\ProductChatController::class, 'send'])
            ->whereNumber('chat')
            ->name('chats.send');

        // Riwayat Pesanan Pembeli
        Route::get('/orders', [BuyerOrdersPageController::class, 'index'])
            ->name('orders.index');

        Route::post('/orders/{id}/receive', [BuyerOrdersPageController::class, 'receive'])
            ->whereNumber('id')
            ->name('orders.receive');

        // Menambahkan Produk ke Keranjang
        Route::post('/cart/items/{product}', [BuyerCartPageController::class, 'store'])
            ->whereNumber('product')
            ->name('cart.store');

        // Keranjang Belanja
        Route::post('/cart/checkout-selected', [BuyerCartPageController::class, 'checkoutSelected'])
            ->name('cart.checkout-selected');

        Route::get('/cart', [BuyerCartPageController::class, 'index'])
            ->name('cart.index');

        Route::patch('/cart/items/{item}', [BuyerCartPageController::class, 'update'])
            ->whereNumber('item')
            ->name('cart.update');

        Route::delete('/cart/items/{item}', [BuyerCartPageController::class, 'destroy'])
            ->whereNumber('item')
            ->name('cart.destroy');

        // Checkout
        Route::get('/checkout', [BuyerCheckoutPageController::class, 'index'])
            ->name('checkout.index');

        Route::post('/checkout', [BuyerCheckoutPageController::class, 'store'])
            ->name('checkout.store');

        Route::post('/checkout/address', [BuyerCheckoutPageController::class, 'storeAddress'])
            ->name('checkout.address.store');

        // Pembayaran QRIS dan Transfer Bank Manual
        Route::get('/transactions/{transaction}/payment', [BuyerPaymentPageController::class, 'show'])
            ->whereNumber('transaction')
            ->name('payment.show');

        Route::post('/transactions/{transaction}/payment', [BuyerPaymentPageController::class, 'create'])
            ->whereNumber('transaction')
            ->name('payment.create');

        Route::get('/transactions/{transaction}/payment/{payment}/qris', [BuyerPaymentPageController::class, 'qrisCode'])
            ->whereNumber('transaction')
            ->whereNumber('payment')
            ->name('payment.qris');

        Route::post('/transactions/{transaction}/payment/{payment}/confirm-qris', [BuyerPaymentPageController::class, 'confirmQris'])
            ->whereNumber('transaction')
            ->whereNumber('payment')
            ->name('payment.confirm-qris');

        Route::post('/transactions/{transaction}/payment/transfer', [BuyerPaymentPageController::class, 'submitTransfer'])
            ->whereNumber('transaction')
            ->name('payment.transfer');

        // Profil Pembeli
        Route::get('/profile', [BuyerProfilePageController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [BuyerProfilePageController::class, 'update'])
            ->name('profile.update');

    });

// =====================================================
// HALAMAN PENJUAL
// =====================================================

Route::middleware(['auth', 'verified'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {

        // Dashboard Penjual
        Route::get('/dashboard', [SellerDashboardPageController::class, 'index'])
            ->name('dashboard');

        // Manajemen Produk
        Route::get('/products', [SellerProductPageController::class, 'index'])
            ->name('products.index');

        Route::get('/products/create', [SellerProductPageController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [SellerProductPageController::class, 'store'])
            ->name('products.store');

        Route::get('/products/{id}/edit', [SellerProductPageController::class, 'edit'])
            ->whereNumber('id')
            ->name('products.edit');

        Route::put('/products/{id}', [SellerProductPageController::class, 'update'])
            ->name('products.update');

        Route::delete('/products/{id}', [SellerProductPageController::class, 'destroy'])
            ->name('products.destroy');

        // Chat Penjual
        Route::get('/chats', [\App\Http\Controllers\ProductChatController::class, 'sellerIndex'])
            ->name('chats.index');

        // Enkripsi Chat Penjual
        Route::post('/encryption-key', [UserEncryptionKeyController::class, 'store'])
            ->name('encryption-key.store');

        Route::get('/chats/{chat}/encryption-key', [UserEncryptionKeyController::class, 'show'])
            ->whereNumber('chat')
            ->name('chats.encryption-key');

        // Detail dan Pengiriman Pesan Chat Penjual
        Route::get('/chats/{chat}', [\App\Http\Controllers\ProductChatController::class, 'sellerShow'])
            ->whereNumber('chat')
            ->name('chats.show');

        Route::post('/chats/{chat}/messages', [\App\Http\Controllers\ProductChatController::class, 'send'])
            ->whereNumber('chat')
            ->name('chats.send');

        // Pesanan Masuk Penjual
        Route::get('/orders', [SellerOrdersPageController::class, 'index'])
            ->name('orders.index');

        Route::post('/orders/{id}/process', [SellerOrdersPageController::class, 'process'])
            ->whereNumber('id')
            ->name('orders.process');

        Route::post('/orders/{id}/ship', [SellerOrdersPageController::class, 'ship'])
            ->whereNumber('id')
            ->name('orders.ship');

        // Pengiriman Penjual
        Route::get('/shipments', [SellerShipmentsPageController::class, 'index'])
            ->name('shipments.index');

        // Profil dan Pengaturan Toko
        Route::get('/profile', [SellerStorePageController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [SellerStorePageController::class, 'update'])
            ->name('profile.update');

        Route::post('/profile/activate', [SellerStorePageController::class, 'activate'])
            ->name('profile.activate');

        Route::post('/profile/deactivate', [SellerStorePageController::class, 'deactivate'])
            ->name('profile.deactivate');

        // Keuangan dan Pencairan
        Route::get('/payouts', [SellerFinancePageController::class, 'index'])
            ->name('payouts.index');

        Route::post('/payouts/withdraw', [SellerWithdrawalRequestController::class, 'store'])
            ->name('payouts.withdraw');

        // Rekening Bank
        Route::get('/bank-accounts', [SellerBankAccountPageController::class, 'index'])
            ->name('bank-accounts.index');

        Route::post('/bank-accounts', [SellerBankAccountPageController::class, 'store'])
            ->name('bank-accounts.store');

        Route::put('/bank-accounts/{id}', [SellerBankAccountPageController::class, 'update'])
            ->name('bank-accounts.update');

        Route::post('/bank-accounts/{id}/primary', [SellerBankAccountPageController::class, 'setPrimary'])
            ->name('bank-accounts.primary');

        Route::delete('/bank-accounts/{id}', [SellerBankAccountPageController::class, 'destroy'])
            ->name('bank-accounts.destroy');

        // Verifikasi Penjual
        Route::get('/verification', [SellerVerificationPageController::class, 'index'])
            ->name('verification.show');

        Route::post('/verification', [SellerVerificationPageController::class, 'store'])
            ->name('verification.store');

    });

// =====================================================
// AUTHENTICATION ROUTES
// =====================================================

require __DIR__.'/auth.php';