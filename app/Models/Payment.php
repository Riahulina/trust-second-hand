<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $fillable = [
        'transaction_id',
        'external_id',
        'gateway_reference',
        'gateway_payment_id',
        'gateway',
        'payment_method',
        'bank_code',
        'va_number',
        'sender_name',
        'transfer_reference',
        'proof_path',
        'verified_by',
        'verified_at',
        'destination_bank_name',
        'destination_account_number',
        'destination_account_holder',
        'amount',
        'status',
        'expired_at',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'expired_at' => 'datetime',
            'paid_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PaymentLog::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}