<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SellerWithdrawalRequest extends Model
{
    protected $fillable = [
        'seller_profile_id',
        'seller_bank_account_id',
        'bank_name',
        'account_number',
        'account_holder',
        'amount',
        'status',
        'reference',
        'proof_path',
        'note',
        'paid_by',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function sellerProfile(): BelongsTo
    {
        return $this->belongsTo(SellerProfile::class);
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

    public function items(): HasMany
    {
        return $this->hasMany(
            SellerWithdrawalRequestItem::class,
            'withdrawal_request_id'
        );
    }

    public function payouts(): BelongsToMany
    {
        return $this->belongsToMany(
            SellerPayout::class,
            'seller_withdrawal_request_items',
            'withdrawal_request_id',
            'seller_payout_id'
        )->withTimestamps();
    }
}