<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPaymentPageController extends Controller
{
    public function __construct(protected PaymentService $paymentService) {}

    /**
     * Menampilkan daftar pembayaran VA.
     */
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending,paid,expired,failed,cancelled'],
            'bank' => ['nullable', 'string', 'max:30'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = Payment::with([
            'transaction.buyer',
            'transaction.sellerProfile',
        ]);

        // Pencarian invoice, nama pembeli, nomor VA, dan referensi pembayaran.
        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($builder) use ($keyword) {
                $builder->where('va_number', 'like', "%{$keyword}%")
                    ->orWhere('external_id', 'like', "%{$keyword}%")
                    ->orWhere('gateway_reference', 'like', "%{$keyword}%")
                    ->orWhereHas('transaction', function ($transactionQuery) use ($keyword) {
                        $transactionQuery->where('invoice_number', 'like', "%{$keyword}%")
                            ->orWhereHas('buyer', function ($buyerQuery) use ($keyword) {
                                $buyerQuery->where('name', 'like', "%{$keyword}%")
                                    ->orWhere('email', 'like', "%{$keyword}%");
                            });
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('bank')) {
            $query->where('bank_code', $request->bank);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $payments = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        // Statistik seluruh data pembayaran, tidak mengikuti filter.
        $statistics = [
            'total' => Payment::count(),
            'pending' => Payment::where('status', 'pending')->count(),
            'paid' => Payment::where('status', 'paid')->count(),
            'expired' => Payment::where('status', 'expired')->count(),
            'failed' => Payment::where('status', 'failed')->count(),
            'total_paid' => Payment::where('status', 'paid')->sum('amount'),
        ];

        $banks = Payment::query()
            ->whereNotNull('bank_code')
            ->where('bank_code', '!=', '')
            ->distinct()
            ->orderBy('bank_code')
            ->pluck('bank_code');

        $destinationBanks = Payment::query()
            ->whereNotNull('destination_bank_name')
            ->distinct()
            ->orderBy('destination_bank_name')
            ->pluck('destination_bank_name');

        $banks = $banks->merge($destinationBanks)->unique()->sort()->values();
        return view('admin.payments.daftar-pembayaran', compact(
            'payments',
            'statistics',
            'banks'
        ));
    }
    /**
     * Memverifikasi pembayaran transfer bank manual.
     */
    public function verify(Request $request, int $payment): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $paymentData = Payment::findOrFail($payment);

        $this->paymentService->verifyBankTransfer(
            $paymentData,
            $request->user()
        );

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Pembayaran transfer berhasil diverifikasi.');
    }
}