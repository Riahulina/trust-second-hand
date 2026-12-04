<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminFaceProfile extends Model
{
    protected $fillable = [
        'user_id',
        'face_encoding',
        'enrolled_at',
    ];

    protected function casts(): array
    {
        return [
            'face_encoding' => 'encrypted',
            'enrolled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}