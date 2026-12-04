<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'buyer_name' => $this->whenLoaded('buyer', fn () => $this->mask($this->buyer?->name)),
            'store' => $this->whenLoaded('sellerProfile', fn () => [
                'id' => $this->sellerProfile->id,
                'store_name' => $this->sellerProfile->store_name,
            ]),
            'created_at' => $this->created_at,
        ];
    }

    /** "Budi Santoso" -> "Budi S." agar identitas pembeli tidak terbuka penuh. */
    private function mask(?string $name): string
    {
        $parts = preg_split('/\s+/', trim((string) $name)) ?: [];
        $first = $parts[0] ?? '';
        $first = $first !== '' ? $first : 'Pengguna';

        return isset($parts[1]) && $parts[1] !== '' ? $first . ' ' . mb_substr($parts[1], 0, 1) . '.' : $first;
    }
}
