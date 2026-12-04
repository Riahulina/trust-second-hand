<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PayoutResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'amount' => (float) $this->amount,
            'fee' => (float) $this->fee,
            'net_amount' => (float) $this->net_amount,
            'reference' => $this->reference,
            'note' => $this->note,

            'proof_path' => $this->proof_path,
            'proof_url' => $this->proof_path
                ? Storage::disk('public')->url($this->proof_path)
                : null,

            'paid_at' => $this->paid_at,
            'paid_by' => $this->whenLoaded('paidBy', fn () => $this->paidBy ? [
                'id' => $this->paidBy->id,
                'name' => $this->paidBy->name,
            ] : null),

            'created_at' => $this->created_at,

            'transaction' => $this->whenLoaded('transaction', fn () => [
                'id' => $this->transaction->id,
                'invoice_number' => $this->transaction->invoice_number,
                'status' => $this->transaction->status,
            ]),

            'seller' => $this->whenLoaded('sellerProfile', fn () => [
                'id' => $this->sellerProfile->id,
                'store_name' => $this->sellerProfile->store_name,
            ]),

            'bank_account' => $this->whenLoaded('bankAccount', fn () => $this->bankAccount ? [
                'bank_name' => $this->bankAccount->bank_name,
                'account_number' => $this->bankAccount->account_number,
                'account_holder' => $this->bankAccount->account_holder,
            ] : null),
        ];
    }
}