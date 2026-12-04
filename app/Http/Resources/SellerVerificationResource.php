<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SellerVerificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isAdmin = (bool) $request->user()?->isAdmin();
        $docUrl = fn (string $type) => url("/api/admin/seller-verifications/{$this->id}/documents/{$type}");

        return [
            'id' => $this->id,
            'status' => $this->status,
            'full_name' => $this->full_name,
            'identity_number' => $this->when($isAdmin, fn () => $this->identity_number), 'admin_note' => $this->admin_note,
            'submitted_at' => $this->submitted_at,
            'reviewed_at' => $this->reviewed_at,
            'has_selfie' => (bool) $this->selfie_path,
            'has_extra_document' => (bool) $this->extra_document_path,

            'seller' => $this->whenLoaded('sellerProfile', fn () => [
                'store_name' => $this->sellerProfile->store_name,
                'owner_name' => $this->sellerProfile->user?->name,
                'owner_email' => $this->sellerProfile->user?->email,
            ]),
            'reviewer' => $this->whenLoaded('reviewer', fn () => $this->reviewer?->name),

            // path file asli tidak pernah dikirim; admin hanya mendapat URL yang butuh token
            'documents' => $this->when($isAdmin, fn () => [
                'id_card' => $docUrl('id_card'),
                'selfie' => $this->selfie_path ? $docUrl('selfie') : null,
                'extra' => $this->extra_document_path ? $docUrl('extra') : null,
            ]),
        ];
    }
}
