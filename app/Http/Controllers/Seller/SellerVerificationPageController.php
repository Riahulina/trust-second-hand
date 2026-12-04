<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitVerificationRequest;
use App\Models\SellerProfile;
use App\Services\SellerVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerVerificationPageController extends Controller
{
    public function __construct(
        private SellerVerificationService $service
    ) {}

    public function index(Request $request): View
    {
        $profile = $this->getSellerProfile($request);

        $verification = $profile->verifications()
            ->latest('id')
            ->first();

        $canSubmit = !$verification ||
            in_array($verification->status, ['rejected', 'revision'], true);

        return view('seller.verification.verifikasi-penjual', [
            'profile' => $profile,
            'verification' => $verification,
            'canSubmit' => $canSubmit,
        ]);
    }

    public function store(
        SubmitVerificationRequest $request
    ): RedirectResponse {
        $profile = $this->getSellerProfile($request);

        $this->service->submit(
            $profile,
            $request->validated(),
            [
                'id_card' => $request->file('id_card'),
                'selfie' => $request->file('selfie'),
                'extra_document' => $request->file('extra_document'),
            ]
        );

        return redirect()
            ->route('seller.verification.show')
            ->with('success', 'Pengajuan verifikasi berhasil dikirim. Silakan tunggu pemeriksaan admin.');
    }

    private function getSellerProfile(Request $request): SellerProfile
    {
        return $request->user()->sellerProfile
            ?? abort(404, 'Profil toko tidak ditemukan.');
    }
}