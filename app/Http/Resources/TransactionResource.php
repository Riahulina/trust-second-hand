<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'status' => $this->status,
            'seller' => $this->whenLoaded('sellerProfile', fn () => [
                'id' => $this->sellerProfile->id,
                'store_name' => $this->sellerProfile->store_name,
                'store_slug' => $this->sellerProfile->store_slug,
            ]),
            'shipping' => [
                'recipient' => $this->shipping_recipient,
                'phone' => $this->shipping_phone,
                'address' => $this->shipping_address,
            ],
            'subtotal' => (float) $this->subtotal,
            'shipping_cost' => (float) $this->shipping_cost,
            'admin_fee' => (float) $this->admin_fee,
            'total_amount' => (float) $this->total_amount,
            'ordered_at' => $this->ordered_at,
            'expires_at' => $this->expires_at,
            'paid_at' => $this->paid_at,
            'completed_at' => $this->completed_at,
            'cancelled_at' => $this->cancelled_at,
            'items' => $this->whenLoaded('details', fn () => $this->details->map(fn ($d) => [
                'product_id' => $d->product_id,
                'product_name' => $d->product_name,
                'price' => (float) $d->price,
                'quantity' => $d->quantity,
                'subtotal' => (float) $d->subtotal,
            ])->values()),
            'payment' => $this->whenLoaded('latestPayment', fn () => $this->latestPayment
                ? new PaymentResource($this->latestPayment)
                : null),

            // ditambahkan untuk frontend: pembeli perlu melihat resi, status refund, dan ulasannya sendiri
            'shipment' => $this->whenLoaded('shipment', fn () => $this->shipment ? [
                'courier' => $this->shipment->courier,
                'service' => $this->shipment->service,
                'tracking_number' => $this->shipment->tracking_number,
                'status' => $this->shipment->status,
                'shipped_at' => $this->shipment->shipped_at,
                'delivered_at' => $this->shipment->delivered_at,
            ] : null),
            'refunds' => $this->whenLoaded('refunds', fn () => $this->refunds->map(fn ($r) => [
                'id' => $r->id,
                'status' => $r->status,
                'reason_type' => $r->reason_type,
                'refund_amount' => $r->refund_amount !== null ? (float) $r->refund_amount : null,
            ])->values()),
            'review' => $this->whenLoaded('review', fn () => $this->review
                ? ['rating' => $this->review->rating, 'comment' => $this->review->comment]
                : null),
            // batas akhir pembeli boleh mengajukan refund (hanya saat status "delivered")
            'refund_deadline' => $this->when(
                $this->status === 'delivered' && $this->relationLoaded('shipment') && $this->shipment?->delivered_at,
                fn () => $this->shipment->delivered_at->copy()->addDays((int) config('marketplace.refund_window_days'))
            ),
        ];
    }
}