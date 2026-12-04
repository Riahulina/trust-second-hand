<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceBankAccount;
use App\Models\Payment;
use App\Services\PaymentService;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class BuyerPaymentPageController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    /**
     * Menampilkan halaman pembayaran transaksi.
     */
    public function show(Request $request, int $transaction): View
    {
        abort_unless($request->user()?->isBuyer(), 403);

        $currentTransaction = $request->user()
            ->transactions()
            ->with([
                'details',
                'sellerProfile',
                'latestPayment',
            ])
            ->findOrFail($transaction);

        $transactionIds = session(
            'checkout_transaction_ids',
            [$currentTransaction->id]
        );

        $relatedTransactions = $request->user()
            ->transactions()
            ->with([
                'latestPayment',
                'sellerProfile',
            ])
            ->whereIn('id', $transactionIds)
            ->orderBy('id')
            ->get();

        $bankAccounts = $this->paymentService->bankAccounts();

        return view('buyer.payment.detail-pembayaran', [
            'transaction' => $currentTransaction,
            'relatedTransactions' => $relatedTransactions,
            'bankAccounts' => $bankAccounts,
        ]);
    }

    /**
     * Membuat pembayaran QRIS simulasi.
     */
    public function create(
        Request $request,
        int $transaction
    ): RedirectResponse {
        abort_unless($request->user()?->isBuyer(), 403);

        $request->validate([
            'payment_method' => [
                'required',
                Rule::in(['qris_simulation']),
            ],
        ]);

        $currentTransaction = $request->user()
            ->transactions()
            ->findOrFail($transaction);

        $this->paymentService->createQrisSimulation(
            $currentTransaction
        );

        return redirect()
            ->route('buyer.payment.show', $currentTransaction->id)
            ->with(
                'success',
                'QRIS berhasil disiapkan.'
            );
    }

    /**
     * Menghasilkan gambar QR Code dalam format SVG.
     */
    public function qrisCode(
        Request $request,
        int $transaction,
        int $payment
    ): Response {
        abort_unless($request->user()?->isBuyer(), 403);

        // Pastikan transaksi milik pembeli yang sedang login.
        $currentTransaction = $request->user()
            ->transactions()
            ->findOrFail($transaction);

        // Pastikan pembayaran benar-benar milik transaksi tersebut.
        $paymentData = Payment::query()
            ->where('id', $payment)
            ->where('transaction_id', $currentTransaction->id)
            ->where('payment_method', 'qris_simulation')
            ->where('status', 'pending')
            ->firstOrFail();

        // Tautan QRIS hanya berlaku sampai batas waktu transaksi.
        $expiresAt = $currentTransaction->expires_at;

        abort_unless(
            $expiresAt && $expiresAt->isFuture(),
            410,
            'Batas waktu pembayaran sudah berakhir.'
        );

        // QR berisi tautan pembayaran unik berdasarkan ID pembayaran.
        $payload = URL::temporarySignedRoute(
            'qris.scan',
            $expiresAt,
            ['payment' => $paymentData->id]
        );

        // Pastikan payload berhasil dibuat.
        abort_if(
            $payload === false || $payload === '',
            500,
            'Data QR Code gagal dibuat.'
        );

        // Membuat QR Code secara langsung.
        $qrCode = new QrCode(
            data: $payload,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 350,
            margin: 15,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            foregroundColor: new Color(0, 0, 0),
            backgroundColor: new Color(255, 255, 255)
        );

        // Mengubah QR Code menjadi gambar SVG.
        $writer = new SvgWriter();

        $result = $writer->write($qrCode);

        // Mengirim gambar langsung ke browser.
        return response(
            $result->getString(),
            200,
            [
                'Content-Type' => 'image/svg+xml',
                'Content-Disposition' => 'inline; filename="qris.svg"',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
    /**
     * Memproses pembayaran ketika tautan QRIS dibuka.
     */
    public function scanQris(
        Request $request,
        int $payment
    ): View|RedirectResponse {
        $paymentData = Payment::query()
            ->with(['transaction.buyer'])
            ->findOrFail($payment);

        abort_unless(
            $paymentData->payment_method === 'qris_simulation',
            404
        );

        $currentTransaction = $paymentData->transaction;

        abort_unless($currentTransaction, 404);

        // Jika pembayaran sudah berhasil, tampilkan hasilnya.
        if ($paymentData->status === 'paid') {
            return view('buyer.payment.pembayaran-berhasil', [
                'paymentData' => $paymentData,
                'currentTransaction' => $currentTransaction,
            ]);
        }

        abort_unless(
            $paymentData->status === 'pending'
            && $currentTransaction->status === 'pending_payment',
            410,
            'Pembayaran ini sudah tidak dapat diproses.'
        );

        if (
            ! $currentTransaction->expires_at
            || $currentTransaction->expires_at->lte(now())
        ) {
            return view('buyer.payment.qris-kedaluwarsa');
        }

        // Setelah halaman QR dibuka, browser mengirim konfirmasi otomatis.
        if ($request->isMethod('post')) {
            $buyer = $currentTransaction->buyer;

            abort_unless($buyer, 404);

            $this->paymentService->confirmQrisSimulation(
                $paymentData,
                $buyer
            );

            $paymentData->refresh();
            $currentTransaction->refresh();

            return view('buyer.payment.pembayaran-berhasil', [
                'paymentData' => $paymentData,
                'currentTransaction' => $currentTransaction,
            ]);
        }

        return view('buyer.payment.konfirmasi-qris', [
            'paymentData' => $paymentData,
            'currentTransaction' => $currentTransaction,
        ]);
    }


    /**
     * Konfirmasi pembayaran QRIS simulasi.
     */
    public function confirmQris(
        Request $request,
        int $transaction,
        int $payment
    ): RedirectResponse {
        abort_unless($request->user()?->isBuyer(), 403);

        // Memastikan transaksi dimiliki pembeli.
        $request->user()
            ->transactions()
            ->findOrFail($transaction);

        // Memastikan pembayaran milik transaksi.
        $paymentData = Payment::query()
            ->where('id', $payment)
            ->where('transaction_id', $transaction)
            ->where('payment_method', 'qris_simulation')
            ->firstOrFail();

        $this->paymentService->confirmQrisSimulation(
            $paymentData,
            $request->user()
        );

        return redirect()
            ->route('buyer.payment.show', $transaction)
            ->with(
                'success',
                'Pembayaran QRIS berhasil dikonfirmasi.'
            );
    }

    /**
     * Mengirim bukti transfer bank manual.
     */
    public function submitTransfer(
        Request $request,
        int $transaction
    ): RedirectResponse {
        abort_unless($request->user()?->isBuyer(), 403);

        $validated = $request->validate([
            'bank_account_id' => [
                'required',
                'integer',
                Rule::exists('marketplace_bank_accounts', 'id')
                    ->where('is_active', true),
            ],

            'sender_name' => [
                'required',
                'string',
                'max:150',
            ],

            'transfer_reference' => [
                'nullable',
                'string',
                'max:100',
            ],

            'proof' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ], [
            'bank_account_id.required' =>
                'Pilih rekening tujuan transfer.',

            'bank_account_id.exists' =>
                'Rekening tujuan tidak tersedia.',

            'sender_name.required' =>
                'Nama pengirim wajib diisi.',


            'proof.required' =>
                'Bukti transfer wajib diunggah.',

            'proof.mimes' =>
                'Bukti transfer harus berupa JPG, PNG, atau PDF.',

            'proof.max' =>
                'Ukuran bukti transfer maksimal 5 MB.',
        ]);

        // Memastikan transaksi dimiliki pembeli.
        $currentTransaction = $request->user()
            ->transactions()
            ->findOrFail($transaction);

        // Memastikan rekening tujuan aktif.
        $bankAccount = MarketplaceBankAccount::query()
            ->whereKey($validated['bank_account_id'])
            ->where('is_active', true)
            ->firstOrFail();

        // Proses pengiriman bukti transfer.
        $this->paymentService->submitBankTransfer(
            $currentTransaction,
            $bankAccount,
            $validated['sender_name'],
            $validated['transfer_reference'] ?? null,
            $validated['proof']
        );

        return redirect()
            ->route('buyer.orders.index')
            ->with(
                'success',
                'Bukti transfer berhasil dikirim dan menunggu verifikasi admin.'
            );
    }
}