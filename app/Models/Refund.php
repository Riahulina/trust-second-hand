<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Refund extends Model
{
    protected $fillable = [
        'transaction_id',
        'buyer_id',
        'reason_type',
        'description',
        'refund_bank_name',
        'refund_account_number',
        'refund_account_holder',
        'seller_response',
        'seller_responded_at',
        'status',
        'refund_amount',
        'refund_reference',
        'restocked',
        'decided_by',
        'admin_decision_note',
        'decided_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'refund_amount' => 'decimal:2',
            'restocked' => 'boolean',
            'seller_responded_at' => 'datetime',
            'decided_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function evidences(): HasMany
    {
        return $this->hasMany(RefundEvidence::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(RefundLog::class);
    }
}
