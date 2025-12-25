<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'room_number' => $this->room_number,
            'monthly_rent' => $this->monthly_rent,
            'capacity' => $this->capacity,
            'notes' => $this->notes,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'tenants' => $this->whenLoaded('tenants', function () {
                return $this->tenants->map(function ($tenant) {
                    return [
                        'id' => $tenant->id,
                        'full_name' => $tenant->full_name,
                        'email' => $tenant->email,
                        'phone' => $tenant->phone,
                        'status' => $tenant->status,
                        'active' => $tenant->active,
                    ];
                });
            }),
            'tenant_count' => $this->whenLoaded('tenants', function () {
                return $this->tenants->where('active', true)->count();
            }),
            'is_available' => $this->whenLoaded('tenants', function () {
                return $this->tenants->where('active', true)->count() < $this->capacity;
            }),
        ];
    }
}
