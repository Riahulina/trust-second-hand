<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductChatMessage extends Model
{
    protected $fillable = [
        'product_chat_id',
        'sender_id',
        'message',
        'encryption_iv',
        'encryption_version',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'encryption_version' => 'integer',
        ];
    }

    public function chat(): BelongsTo
    {
        return $this->belongsTo(ProductChat::class, 'product_chat_id');
    }

    public function productChat(): BelongsTo
    {
        return $this->belongsTo(ProductChat::class, 'product_chat_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}