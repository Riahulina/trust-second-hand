<?php

namespace App\Services;

use App\Exceptions\XenditException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Pembungkus Xendit Payments API v3 (Virtual Account sekali bayar).
 */
class XenditService
{
    /**
     * Membuat Virtual Account dengan nominal tetap (type PAY).
     *
     * @return array{payment_request_id: ?string, va_number: string, status: ?string}
     */
    public function createVirtualAccount(
        string $referenceId,
        string $channelCode,
        int $amount,
        Carbon $expiresAt,
        string $displayName,
        string $description
    ): array {
        $payload = [
            'reference_id' => $referenceId,
            'type' => 'PAY',
            'country' => 'ID',
            'currency' => 'IDR',
            'request_amount' => $amount,
            'channel_code' => $channelCode,
            'description' => $description,
            'channel_properties' => [
                'expires_at' => $expiresAt->copy()->utc()->format('Y-m-d\TH:i:s\Z'),
                'display_name' => $this->cleanName($displayName),
            ],
        ];

        $response = $this->client()->post('/v3/payment_requests', $payload);

        if ($response->failed()) {
            Log::warning('Xendit: gagal membuat VA', ['status' => $response->status(), 'body' => $response->json()]);

            throw new XenditException(
                $response->json('message') ?: 'Gagal membuat Virtual Account di Xendit.'
            );
        }

        $json = $response->json();
        $action = collect($json['actions'] ?? [])->firstWhere('descriptor', 'VIRTUAL_ACCOUNT_NUMBER');

        if (empty($action['value'])) {
            Log::warning('Xendit: respons VA tanpa nomor', ['body' => $json]);
            throw new XenditException('Xendit tidak mengembalikan nomor Virtual Account.');
        }

        return [
            'payment_request_id' => $json['payment_request_id'] ?? ($json['id'] ?? null),
            'va_number' => $action['value'],
            'status' => $json['status'] ?? null,
        ];
    }

    /** Membatalkan payment request (VA tidak bisa dibayar lagi). */
    public function cancelPaymentRequest(string $paymentRequestId): void
    {
        $response = $this->client()->post("/v3/payment_requests/{$paymentRequestId}/cancel");

        if ($response->failed()) {
            throw new XenditException($response->json('message') ?: 'Gagal membatalkan payment request.');
        }
    }

    /** Khusus sandbox: mensimulasikan pembeli membayar VA. Hasilnya datang lewat webhook. */
    public function simulatePayment(string $paymentRequestId, int $amount): array
    {
        $response = $this->client()->post("/v3/payment_requests/{$paymentRequestId}/simulate", ['amount' => $amount]);

        if ($response->failed()) {
            throw new XenditException($response->json('message') ?: 'Simulasi pembayaran gagal.');
        }

        return $response->json() ?? [];
    }

    private function client(): PendingRequest
    {
        $secret = config('marketplace.xendit.secret_key');

        if (blank($secret)) {
            throw new XenditException('XENDIT_SECRET_KEY belum diatur di file .env.');
        }

        return Http::baseUrl(config('marketplace.xendit.base_url'))
            ->withBasicAuth($secret, '')
            ->withHeaders(['api-version' => config('marketplace.xendit.api_version')])
            ->acceptJson()
            ->asJson()
            ->timeout(20);
    }

    /** Nama tampilan VA: hanya huruf, angka, spasi; maksimal 30 karakter. */
    private function cleanName(string $name): string
    {
        $clean = trim(preg_replace('/[^A-Za-z0-9 ]/', '', $name) ?? '');

        return substr($clean !== '' ? $clean : 'Pembeli', 0, 30);
    }
}
