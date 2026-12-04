<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->external_id,
            'bank' => $this->bank_code,
            'va_number' => $this->va_number,
            'amount' => (float) $this->amount,
            'status' => $this->status,
            'expired_at' => $this->expired_at,
            'paid_at' => $this->paid_at,
        ];
    }
}
