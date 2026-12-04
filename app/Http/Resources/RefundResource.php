<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RefundResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $role = $request->user()?->role ?? 'buyer';

        return [
            'id' => $this->id,
            'status' => $this->status,
            'reason_type' => $this->reason_type,
            'description' => $this->description,
            'seller_response' => $this->seller_response,
            'seller_responded_at' => $this->seller_responded_at,
            'refund_amount' => $this->refund_amount !== null ? (float) $this->refund_amount : null,
            'admin_decision_note' => $this->admin_decision_note,
            'decided_at' => $this->decided_at,
            'completed_at' => $this->completed_at,
            'restocked' => (bool) $this->restocked,
            'created_at' => $this->created_at,

            'transaction' => $this->whenLoaded('transaction', fn () => [
                'id' => $this->transaction->id,
                'invoice_number' => $this->transaction->invoice_number,
                'total_amount' => (float) $this->transaction->total_amount,
                'status' => $this->transaction->status,
            ]),
            'buyer' => $this->whenLoaded('buyer', fn () => ['id' => $this->buyer->id, 'name' => $this->buyer->name]),

            // rekening tujuan dana: tidak perlu dilihat penjual
            'destination' => $this->when($role !== 'seller', fn () => [
                'bank_name' => $this->refund_bank_name,
                'account_number' => $this->refund_account_number,
                'account_holder' => $this->refund_account_holder,
                'reference' => $this->refund_reference,
            ]),

            'evidences' => $this->whenLoaded('evidences', fn () => $this->evidences->map(fn ($e) => [
                'id' => $e->id,
                'type' => $e->file_type,
                'url' => url("/api/{$role}/refunds/{$this->id}/evidence/{$e->id}"),
            ])->values()),

            'logs' => $this->whenLoaded('logs', fn () => $this->logs->map(fn ($l) => [
                'action' => $l->action,
                'from' => $l->from_status,
                'to' => $l->to_status,
                'note' => $l->note,
                'actor' => $l->actor?->name,
                'at' => $l->created_at,
            ])->values()),
        ];
    }
}
