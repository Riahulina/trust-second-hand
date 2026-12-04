<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Tampilan transaksi untuk penjual dan admin. */
class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isAdmin = (bool) $request->user()?->isAdmin();

        $base = (new TransactionResource($this->resource))->resolve($request);

        return $base + [
            'buyer' => $this->whenLoaded('buyer', fn () => [
                'id' => $this->buyer->id,
                'name' => $this->buyer->name,
            ] + ($isAdmin ? ['email' => $this->buyer->email] : [])),

            'shipment' => $this->whenLoaded('shipment', fn () => $this->shipment ? [
                'status' => $this->shipment->status,
                'shipped_at' => $this->shipment->shipped_at,
                'delivered_at' => $this->shipment->delivered_at,
            ] : null),

            'payout' => $this->whenLoaded('payout', fn () => $this->payout ? [
                'id' => $this->payout->id,
                'status' => $this->payout->status,
                'net_amount' => (float) $this->payout->net_amount,
            ] : null),

            'refunds' => $this->whenLoaded('refunds', fn () => $this->refunds->map(fn ($r) => [
                'id' => $r->id,
                'status' => $r->status,
                'reason_type' => $r->reason_type,
                'refund_amount' => $r->refund_amount !== null
                    ? (float) $r->refund_amount
                    : null,
            ])->values()),
        ];
    }
}
