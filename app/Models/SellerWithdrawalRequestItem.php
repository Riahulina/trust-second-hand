<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerWithdrawalRequestItem extends Model
{
    protected $fillable = [
        'withdrawal_request_id',
        'seller_payout_id',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function withdrawalRequest(): BelongsTo
    {
        return $this->belongsTo(
            SellerWithdrawalRequest::class,
            'withdrawal_request_id'
        );
    }

    public function payout(): BelongsTo
    {
        return $this->belongsTo(
            SellerPayout::class,
            'seller_payout_id'
        );
    }
}