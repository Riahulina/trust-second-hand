<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reason' => $this->reason,
            'description' => $this->description,
            'status' => $this->status,
            'admin_note' => $this->admin_note,
            'created_at' => $this->created_at,
            'reporter' => $this->whenLoaded('reporter', fn () => ['id' => $this->reporter->id, 'name' => $this->reporter->name]),
            'reported_user' => $this->whenLoaded('reportedUser', fn () => $this->reportedUser
                ? ['id' => $this->reportedUser->id, 'name' => $this->reportedUser->name, 'role' => $this->reportedUser->role]
                : null),
            'product' => $this->whenLoaded('product', fn () => $this->product
                ? ['id' => $this->product->id, 'name' => $this->product->name, 'slug' => $this->product->slug]
                : null),
            'handled_by' => $this->whenLoaded('handler', fn () => $this->handler?->name),
        ];
    }
}
