<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\FaceVerificationController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\RoleRegistrationController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\AdminFaceEnrollmentController;
use App\Http\Controllers\Auth\AdminGoogleAuthenticatorController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {

    // Pilihan jenis akun
    Route::get('register', [RoleRegistrationController::class, 'create'])
        ->name('register');

    // Pendaftaran Pembeli
    Route::get('register/pembeli', [RoleRegistrationController::class, 'createBuyer'])
        ->name('register.buyer');

    Route::post('register/pembeli', [RoleRegistrationController::class, 'storeBuyer'])
        ->name('register.buyer.store');

    // Pendaftaran Penjual
    Route::get('register/penjual', [RoleRegistrationController::class, 'createSeller'])
        ->name('register.seller');

    Route::post('register/penjual', [RoleRegistrationController::class, 'storeSeller'])
        ->name('register.seller.store');

    // Login
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Verifikasi wajah admin
    Route::get('admin/face-verification', [FaceVerificationController::class, 'show'])
        ->name('admin.face.show');

    Route::post('admin/face-verification/detect', [FaceVerificationController::class, 'detect'])
        ->name('admin.face.detect');

    Route::post('admin/face-verification/cancel', [FaceVerificationController::class, 'cancel'])
        ->name('admin.face.cancel');

    // Forgot password
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    // Reset password
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');

});


    // =====================================================
    // GOOGLE AUTHENTICATOR ADMIN
    // =====================================================

    Route::get('admin/authenticator/setup', [
        AdminGoogleAuthenticatorController::class,
        'setup'
    ])->name('admin.otp.setup');

    Route::post('admin/authenticator/setup/confirm', [
        AdminGoogleAuthenticatorController::class,
        'confirmSetup'
    ])->name('admin.otp.setup.confirm');

    Route::get('admin/authenticator/challenge', [
        AdminGoogleAuthenticatorController::class,
        'challenge'
    ])->name('admin.otp.challenge');

    Route::post('admin/authenticator/challenge', [
        AdminGoogleAuthenticatorController::class,
        'verify'
    ])->name('admin.otp.verify');


// =====================================================
// PENDAFTARAN WAJAH ADMIN
// Semua route DI LUAR middleware guest, karena admin bisa
// sedang login (daftar ulang setelah reset wajah) maupun
// belum login penuh (login pertama kali).
// Akses tetap dijaga oleh pendingAdmin() di controller.
// =====================================================

// Halaman pendaftaran wajah admin
Route::get('admin/face-enrollment', [AdminFaceEnrollmentController::class, 'show'])
    ->name('admin.face.enrollment');

// Frame kamera untuk pendaftaran dengan challenge (kedip + nengok)
Route::post('admin/face-enrollment/detect', [AdminFaceEnrollmentController::class, 'detect'])
    ->middleware('throttle:600,1')
    ->name('admin.face.enrollment.detect');

// Pendaftaran satu foto (sudah dinonaktifkan, mengembalikan 410)
Route::post('admin/face-enrollment', [AdminFaceEnrollmentController::class, 'store'])
    ->name('admin.face.enrollment.store');


// Route khusus pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Verifikasi email
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // Konfirmasi password
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    // Update password
    Route::put('password', [PasswordController::class, 'update'])
        ->name('password.update');

    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

});