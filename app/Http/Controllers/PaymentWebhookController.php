<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __construct(private PaymentService $payments)
    {
    }

    public function handle(Request $request): JsonResponse
    {
        $expected = (string) config('marketplace.xendit.callback_token');

        // gagal tertutup: tanpa token terkonfigurasi, semua webhook ditolak
        if ($expected === '') {
            return response()->json(['message' => 'Webhook token belum dikonfigurasi.'], 500);
        }

        // Xendit tidak menandatangani isi webhook; keaslian diperiksa dari token statis di header
        if (! hash_equals($expected, (string) $request->header('x-callback-token', ''))) {
            return response()->json(['message' => 'Token tidak valid.'], 401);
        }

        $result = $this->payments->handleWebhook(
            $request->input('event'),
            (array) $request->input('data', []),
            $request->all(),
            $request->ip()
        );

        // balas 2xx agar Xendit berhenti mengirim ulang; error tak terduga (exception) otomatis menjadi 500
        return response()->json(['received' => true, 'result' => $result]);
    }
}
