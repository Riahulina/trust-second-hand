<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\Refund;
use App\Models\Report;
use App\Models\Review;
use App\Models\SellerWithdrawalRequest;
use App\Models\SellerProfile;
use App\Models\SellerVerification;
use App\Models\Transaction;
use App\Services\NotificationService as N;

/**
 * Semua notifikasi dan perhitungan rating dipasang di sini lewat event Eloquent,
 * sehingga service/controller lain tidak perlu diubah. Dipanggil sekali dari AppServiceProvider::boot().
 */
class ModelObservers
{
    public static function register(): void
    {
        // ----- verifikasi penjual -----
        SellerVerification::created(function (SellerVerification $v) {
            N::notifyAdmins('verification.submitted', 'Pengajuan verifikasi baru', "{$v->full_name} mengajukan verifikasi penjual.", ['verification_id' => $v->id]);
        });

        SellerVerification::updated(function (SellerVerification $v) {
            if (! $v->wasChanged('status') || $v->status === 'pending') {
                return;
            }

            $label = ['approved' => 'disetujui', 'rejected' => 'ditolak', 'revision' => 'perlu diperbaiki'][$v->status] ?? $v->status;

            N::notify(
                $v->sellerProfile?->user,
                "verification.{$v->status}",
                "Verifikasi {$label}",
                $v->admin_note ?: 'Status verifikasi identitas Anda diperbarui.',
                ['verification_id' => $v->id]
            );
        });

        // ----- produk diblokir / dibuka -----
        Product::updated(function (Product $p) {
            if (! $p->wasChanged('status')) {
                return;
            }

            $owner = $p->sellerProfile?->user;

            if ($p->status === 'banned') {
                N::notify($owner, 'product.banned', 'Produk diblokir admin', "Produk \"{$p->name}\" diblokir karena melanggar aturan.", ['product_id' => $p->id]);
            } elseif ($p->getOriginal('status') === 'banned') {
                N::notify($owner, 'product.unbanned', 'Blokir produk dibuka', "Produk \"{$p->name}\" sudah dibuka blokirnya (status: inactive).", ['product_id' => $p->id]);
            }
        });

        // ----- transaksi -----
        Transaction::updated(function (Transaction $t) {
            if (! $t->wasChanged('status')) {
                return;
            }

            $buyer = $t->buyer;
            $seller = $t->sellerProfile?->user;
            $data = ['transaction_id' => $t->id, 'invoice' => $t->invoice_number];

            match ($t->status) {
                'paid' => [
                    N::notify($buyer, 'order.paid', 'Pembayaran diterima', "Pembayaran {$t->invoice_number} berhasil. Penjual akan segera memproses pesanan.", $data),
                    N::notify($seller, 'order.new', 'Pesanan baru', "Ada pesanan baru {$t->invoice_number} yang sudah dibayar.", $data),
                ],
                'shipped' => N::notify($buyer, 'order.shipped', 'Pesanan dikirim', "Pesanan {$t->invoice_number} sudah dikirim penjual.", $data),
                'delivered' => N::notify($seller, 'order.delivered', 'Pesanan diterima', "Pesanan {$t->invoice_number} sudah diterima pembeli.", $data),
                'completed' => N::notify($seller, 'order.completed', 'Transaksi selesai', "Transaksi {$t->invoice_number} selesai. Dana masuk antrean pencairan.", $data),
                'refunded' => N::notify($buyer, 'order.refunded', 'Dana dikembalikan', "Refund untuk {$t->invoice_number} sudah diproses.", $data),
                'cancelled' => $t->getOriginal('status') === 'pending_payment'
                    ? N::notify($buyer, 'order.cancelled', 'Pesanan dibatalkan', "Pesanan {$t->invoice_number} dibatalkan.", $data)
                    : null,
                default => null,
            };
        });

        // ----- refund -----
        Refund::created(function (Refund $r) {
            $tx = $r->transaction;
            $data = ['refund_id' => $r->id, 'invoice' => $tx?->invoice_number];

            N::notify($tx?->sellerProfile?->user, 'refund.requested', 'Pengajuan refund', "Pembeli mengajukan refund untuk {$tx?->invoice_number}. Mohon beri tanggapan.", $data);
            N::notifyAdmins('refund.requested', 'Pengajuan refund baru', "Refund baru untuk {$tx?->invoice_number}.", $data);
        });

        Refund::updated(function (Refund $r) {
            if (! $r->wasChanged('status')) {
                return;
            }

            $tx = $r->transaction;
            $seller = $tx?->sellerProfile?->user;
            $data = ['refund_id' => $r->id, 'invoice' => $tx?->invoice_number];

            match ($r->status) {
                'seller_responded' => N::notifyAdmins('refund.seller_responded', 'Penjual menanggapi refund', "Penjual menanggapi refund {$tx?->invoice_number}.", $data),
                'under_review' => N::notifyAdmins('refund.under_review', 'Refund perlu diputuskan', "Refund {$tx?->invoice_number} menunggu keputusan admin.", $data),
                'approved' => [
                    N::notify($r->buyer, 'refund.approved', 'Refund disetujui', 'Refund Anda disetujui. Dana akan ditransfer ke rekening yang Anda berikan.', $data),
                    N::notify($seller, 'refund.approved', 'Refund disetujui', "Refund {$tx?->invoice_number} disetujui admin.", $data),
                ],
                'rejected' => [
                    N::notify($r->buyer, 'refund.rejected', 'Refund ditolak', $r->admin_decision_note ?: 'Pengajuan refund Anda ditolak.', $data),
                    N::notify($seller, 'refund.rejected', 'Refund ditolak', "Refund {$tx?->invoice_number} ditolak; transaksi dilanjutkan.", $data),
                ],
                'completed' => N::notify($r->buyer, 'refund.completed', 'Dana refund ditransfer', 'Dana refund sudah ditransfer ke rekening Anda.', $data),
                default => null,
            };
        });

       // ----- pencairan dana -----
        SellerWithdrawalRequest::updated(function (SellerWithdrawalRequest $r) {
            if (! $r->wasChanged('status')) {
                return;
            }

            $owner = $r->sellerProfile?->user;
            $data = ['withdrawal_request_id' => $r->id];

            match ($r->status) {
                'paid' => N::notify(
                    $owner,
                    'payout.paid',
                    'Dana dicairkan',
                    'Pengajuan pencairan sebesar Rp' .
                        number_format((float) $r->amount, 0, ',', '.') .
                        ' sudah ditransfer.',
                    $data
                ),
                'failed' => N::notify(
                    $owner,
                    'payout.failed',
                    'Pencairan gagal',
                    $r->note ?: 'Pengajuan pencairan dana gagal. Saldo yang dialokasikan telah tersedia kembali.',
                    $data
                ),
                default => null,
            };
        });

        // ----- ulasan & rating -----
        Review::created(function (Review $r) {
            self::recalcRating($r->seller_profile_id);
            N::notify(SellerProfile::find($r->seller_profile_id)?->user, 'review.new', 'Ulasan baru', "Anda menerima ulasan bintang {$r->rating}.", ['review_id' => $r->id]);
        });

        Review::deleted(fn (Review $r) => self::recalcRating($r->seller_profile_id));

        // ----- laporan -----
        Report::created(function (Report $r) {
            N::notifyAdmins('report.new', 'Laporan baru', "Laporan baru: {$r->reason}.", ['report_id' => $r->id]);
        });

        Report::updated(function (Report $r) {
            if ($r->wasChanged('status') && in_array($r->status, ['resolved', 'dismissed'], true)) {
                N::notify($r->reporter, "report.{$r->status}", 'Laporan Anda ditindaklanjuti', $r->admin_note ?: 'Laporan Anda sudah diperiksa admin.', ['report_id' => $r->id]);
            }
        });
    }

    /** Rating toko = rata-rata semua ulasan yang masih ada. */
    private static function recalcRating(int $sellerProfileId): void
    {
        $agg = Review::where('seller_profile_id', $sellerProfileId)
            ->selectRaw('COUNT(*) as total, AVG(rating) as average')
            ->first();

        SellerProfile::where('id', $sellerProfileId)->update([
            'rating_count' => (int) ($agg->total ?? 0),
            'rating_average' => round((float) ($agg->average ?? 0), 2),
        ]);
    }
}
