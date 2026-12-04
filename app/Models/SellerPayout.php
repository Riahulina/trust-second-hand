<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SellerPayout extends Model
{
    protected $fillable = [
        'seller_profile_id',
        'transaction_id',
        'seller_bank_account_id',
        'amount',
        'fee',
        'net_amount',
        'status',
        'reference',
        'note',
        'paid_at',
        'proof_path',
        'paid_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'fee' => 'decimal:2',
            'net_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function sellerProfile(): BelongsTo
    {
        return $this->belongsTo(SellerProfile::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(
            SellerBankAccount::class,
            'seller_bank_account_id'
        );
    }

    public function paidBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function withdrawalItems(): HasMany
    {
        return $this->hasMany(
            SellerWithdrawalRequestItem::class,
            'seller_payout_id'
        );
    }

    public function withdrawalRequests(): BelongsToMany
    {
        return $this->belongsToMany(
            SellerWithdrawalRequest::class,
            'seller_withdrawal_request_items',
            'seller_payout_id',
            'withdrawal_request_id'
        )->withPivot('amount')->withTimestamps();
    }
}