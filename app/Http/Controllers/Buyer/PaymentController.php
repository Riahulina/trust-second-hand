<?php

namespace App\Http\Controllers\Buyer;

use App\Exceptions\XenditException;
use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Services\PaymentService;
use App\Services\XenditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments, private XenditService $xendit)
    {
    }

    public function banks(): JsonResponse
    {
        return response()->json(['banks' => $this->payments->banks()]);
    }

    /** Membuat (atau mengambil kembali) Virtual Account untuk sebuah transaksi. */
    public function pay(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'bank' => ['required', Rule::in(array_keys(config('marketplace.xendit.banks')))],
        ], [
            'bank.required' => 'Pilih bank untuk Virtual Account.',
            'bank.in' => 'Bank tidak tersedia.',
        ]);

        $transaction = $request->user()->transactions()->findOrFail($id);

        try {
            $payment = $this->payments->createVirtualAccount($transaction, $data['bank']);
        } catch (XenditException $e) {
            Log::error('Pembuatan VA gagal', ['transaction_id' => $transaction->id, 'error' => $e->getMessage()]);

            return response()->json([
                'message' => 'Layanan pembayaran sedang bermasalah. Coba lagi beberapa saat.',
                'detail' => config('app.debug') ? $e->getMessage() : null,
            ], 502);
        }

        return response()->json([
            'message' => 'Virtual Account siap. Transfer sesuai nominal sebelum batas waktu.',
            'payment' => new PaymentResource($payment),
        ]);
    }

    /** Hanya sandbox (XENDIT_SIMULATE=true): meminta Xendit mensimulasikan pembayaran. */
    public function simulate(Request $request, int $id): JsonResponse
    {
        abort_unless(config('marketplace.xendit.simulate_enabled'), 404);

        $transaction = $request->user()->transactions()->findOrFail($id);
        $payment = $transaction->payments()->where('status', 'pending')->latest('id')->first();

        if (! $payment || ! $payment->gateway_reference) {
            throw ValidationException::withMessages(['transaction' => ['Belum ada Virtual Account aktif untuk transaksi ini.']]);
        }

        try {
            $result = $this->xendit->simulatePayment($payment->gateway_reference, (int) round((float) $payment->amount));
        } catch (XenditException $e) {
            return response()->json(['message' => $e->getMessage()], 502);
        }

        return response()->json([
            'message' => 'Simulasi dikirim. Status berubah setelah webhook dari Xendit diterima.',
            'result' => $result,
        ]);
    }
}
