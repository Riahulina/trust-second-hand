<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class SellerVerification extends Model
{
    protected $fillable = [
        'seller_profile_id',
        'full_name',
        'identity_number',
        'identity_number_hash',
        'id_card_path',
        'selfie_path',
        'extra_document_path',
        'status',
        'admin_note',
        'reviewed_by',
        'submitted_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function setIdentityNumberAttribute($value): void
    {
        if ($value === null || $value === '') {
            $this->attributes['identity_number'] = $value;
            return;
        }

        $nik = trim((string) $value);

        $this->attributes['identity_number'] = Crypt::encryptString($nik);
        $this->attributes['identity_number_hash'] = hash('sha256', $nik);
    }

    public function getIdentityNumberAttribute($value): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Mendukung pembacaan data lama sebelum proses migrasi enkripsi.
            return $value;
        }
    }

    public function sellerProfile(): BelongsTo
    {
        return $this->belongsTo(SellerProfile::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}