<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Refund;
use App\Models\RefundLog;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RefundService
{
    /** Status yang masih boleh diputuskan admin. */
    private const OPEN = ['requested', 'seller_responded', 'under_review'];

    public function __construct(private OrderService $orders)
    {
    }

    /** Pembeli mengajukan refund beserta bukti foto/video. delivered -> refund_requested */
    public function request(Transaction $transaction, User $buyer, array $data, array $files): Refund
    {
        $stored = [];

        try {
            return DB::transaction(function () use ($transaction, $buyer, $data, $files, &$stored) {
                $tx = Transaction::with('shipment')->lockForUpdate()->findOrFail($transaction->id);

                if ($tx->status !== 'delivered') {
                    throw ValidationException::withMessages(['transaction' => ['Refund hanya bisa diajukan setelah barang diterima dan sebelum transaksi selesai.']]);
                }

                $window = (int) config('marketplace.refund_window_days');
                $deliveredAt = $tx->shipment?->delivered_at;

                if (! $deliveredAt || $deliveredAt->copy()->addDays($window)->isPast()) {
                    throw ValidationException::withMessages(['transaction' => ["Batas pengajuan refund ({$window} hari setelah barang diterima) sudah lewat."]]);
                }

                if ($tx->refunds()->exists()) {
                    throw ValidationException::withMessages(['transaction' => ['Transaksi ini sudah pernah diajukan refund.']]);
                }

                $refund = Refund::create([
                    'transaction_id' => $tx->id,
                    'buyer_id' => $buyer->id,
                    'reason_type' => $data['reason_type'],
                    'description' => $data['description'],
                    'refund_bank_name' => $data['refund_bank_name'],
                    'refund_account_number' => $data['refund_account_number'],
                    'refund_account_holder' => $data['refund_account_holder'],
                    'status' => 'requested',
                ]);

                foreach ($files as $file) {
                    // bukti disimpan privat; hanya pembeli, penjual terkait, dan admin yang bisa melihat
                    $path = $file->store("refund-evidences/{$refund->id}", 'local');
                    $stored[] = $path;

                    $refund->evidences()->create([
                        'file_path' => $path,
                        'file_type' => str_starts_with((string) $file->getMimeType(), 'video/') ? 'video' : 'image',
                    ]);
                }

                $tx->update(['status' => 'refund_requested']);
                $this->log($refund, $buyer, 'requested', null, 'requested', $data['description']);

                return $refund->load('evidences');
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($stored);
            throw $e;
        }
    }

    /** Penjual menanggapi pengajuan. requested -> seller_responded */
    public function respond(Refund $refund, User $seller, string $response): Refund
    {
        return DB::transaction(function () use ($refund, $seller, $response) {
            $r = Refund::lockForUpdate()->findOrFail($refund->id);

            if ($r->status !== 'requested') {
                throw ValidationException::withMessages(['status' => ['Pengajuan ini tidak lagi menunggu tanggapan penjual.']]);
            }

            $r->update(['seller_response' => $response, 'seller_responded_at' => now(), 'status' => 'seller_responded']);
            $this->log($r, $seller, 'seller_responded', 'requested', 'seller_responded', $response);

            return $r;
        });
    }

    /** Admin mulai memeriksa. */
    public function startReview(Refund $refund, User $admin): Refund
    {
        return DB::transaction(function () use ($refund, $admin) {
            $r = $this->lockOpen($refund);
            $from = $r->status;

            $r->update(['status' => 'under_review']);
            $this->log($r, $admin, 'review_started', $from, 'under_review');

            return $r;
        });
    }

    /** Admin menyetujui; nominal boleh sebagian (default: seluruh total pembayaran). */
    public function approve(Refund $refund, User $admin, ?float $amount, ?string $note): Refund
    {
        return DB::transaction(function () use ($refund, $admin, $amount, $note) {
            $r = $this->lockOpen($refund);
            $tx = Transaction::findOrFail($r->transaction_id);
            $total = (float) $tx->total_amount;
            $amount ??= $total;

            if ($amount <= 0 || $amount > $total) {
                throw ValidationException::withMessages(['refund_amount' => ['Nominal refund harus lebih dari 0 dan tidak melebihi total pembayaran (Rp' . number_format($total, 0, ',', '.') . ').']]);
            }

            $from = $r->status;
            $r->update([
                'status' => 'approved',
                'refund_amount' => $amount,
                'decided_by' => $admin->id,
                'admin_decision_note' => $note,
                'decided_at' => now(),
            ]);
            $this->log($r, $admin, 'approved', $from, 'approved', $note);

            return $r;
        });
    }

    /** Admin menolak: transaksi dilanjutkan sampai selesai dan dana penjual masuk antrean pencairan. */
    public function reject(Refund $refund, User $admin, string $note): Refund
    {
        return DB::transaction(function () use ($refund, $admin, $note) {
            $r = $this->lockOpen($refund);
            $tx = Transaction::findOrFail($r->transaction_id);
            $from = $r->status;

            $r->update([
                'status' => 'rejected',
                'decided_by' => $admin->id,
                'admin_decision_note' => $note,
                'decided_at' => now(),
            ]);
            $this->log($r, $admin, 'rejected', $from, 'rejected', $note);

            $this->orders->complete($tx, $admin, 'order.completed_after_refund_rejected', ['refund_requested']);

            return $r;
        });
    }

    /**
     * Admin menandai dana sudah ditransfer ke pembeli.
     * Refund penuh -> transaksi "refunded"; refund sebagian -> transaksi selesai dengan dana penjual dipotong.
     */
    public function complete(Refund $refund, User $admin, string $reference, bool $restock = false): Refund
    {
        return DB::transaction(function () use ($refund, $admin, $reference, $restock) {
            $r = Refund::lockForUpdate()->findOrFail($refund->id);

            if ($r->status !== 'approved') {
                throw ValidationException::withMessages(['status' => ['Refund harus berstatus disetujui sebelum ditandai selesai.']]);
            }

            $tx = Transaction::with('details')->lockForUpdate()->findOrFail($r->transaction_id);
            $isFull = (float) $r->refund_amount >= (float) $tx->total_amount;
            $restock = $restock && $isFull;   // barang hanya masuk stok lagi pada refund penuh

            $r->update([
                'status' => 'completed',
                'refund_reference' => $reference,
                'restocked' => $restock,
                'completed_at' => now(),
            ]);

            if ($restock) {
                foreach ($tx->details as $d) {
                    Product::withTrashed()->where('id', $d->product_id)->increment('stock', $d->quantity);
                }
            }

            if ($isFull) {
                $tx->update(['status' => 'refunded']);
            } else {
                $this->orders->complete($tx, $admin, 'order.completed_after_partial_refund', ['refund_requested'], (float) $r->refund_amount);
            }

            $this->log($r, $admin, 'completed', 'approved', 'completed', "Ref. transfer: {$reference}");
            ActivityLogger::log($admin, 'refund.completed', $r, "Refund #{$r->id} selesai (Rp" . number_format((float) $r->refund_amount, 0, ',', '.') . ').', ['reference' => $reference, 'restocked' => $restock]);

            return $r;
        });
    }

    /** Terjadwal: pengajuan yang tidak ditanggapi penjual tepat waktu naik ke admin. */
    public function escalateOverdue(): int
    {
        $count = 0;

        Refund::where('status', 'requested')
            ->where('created_at', '<', now()->subDays((int) config('marketplace.seller_response_days')))
            ->chunkById(50, function ($rows) use (&$count) {
                foreach ($rows as $refund) {
                    DB::transaction(function () use ($refund, &$count) {
                        $r = Refund::lockForUpdate()->find($refund->id);

                        if ($r && $r->status === 'requested') {
                            $r->update(['status' => 'under_review']);
                            $this->log($r, null, 'auto_escalated', 'requested', 'under_review', 'Penjual tidak menanggapi tepat waktu.');
                            $count++;
                        }
                    });
                }
            });

        return $count;
    }

    public function evidenceResponse(Refund $refund, int $evidenceId): StreamedResponse
    {
        $evidence = $refund->evidences()->findOrFail($evidenceId);

        abort_unless(Storage::disk('local')->exists($evidence->file_path), 404, 'File bukti tidak ditemukan.');

        return Storage::disk('local')->response($evidence->file_path);
    }

    private function lockOpen(Refund $refund): Refund
    {
        $r = Refund::lockForUpdate()->findOrFail($refund->id);

        if (! in_array($r->status, self::OPEN, true)) {
            throw ValidationException::withMessages(['status' => ['Pengajuan ini sudah diputuskan.']]);
        }

        return $r;
    }

    private function log(Refund $refund, ?User $actor, string $action, ?string $from, ?string $to, ?string $note = null): void
    {
        RefundLog::create([
            'refund_id' => $refund->id,
            'actor_id' => $actor?->id,
            'action' => $action,
            'from_status' => $from,
            'to_status' => $to,
            'note' => $note,
        ]);
    }
}
