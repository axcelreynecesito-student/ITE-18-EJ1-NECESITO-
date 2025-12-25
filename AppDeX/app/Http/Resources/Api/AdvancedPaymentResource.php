<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdvancedPaymentResource extends JsonResource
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
            'amount' => number_format($this->amount, 2),
            'used_amount' => number_format($this->used_amount, 2),
            'remaining_amount' => number_format($this->amount - $this->used_amount, 2),
            'payment_date' => $this->payment_date ? $this->payment_date->format('Y-m-d H:i:s') : null,
            'method' => $this->method,
            'receipt_no' => $this->receipt_no,
            'note' => $this->note,
            'status' => $this->status,
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updated_at ? $this->updated_at->format('Y-m-d H:i:s') : null,
            'tenant' => $this->whenLoaded('tenant', function () {
                if (!$this->tenant) return null;
                return [
                    'id' => $this->tenant->id,
                    'full_name' => $this->tenant->full_name,
                    'email' => $this->tenant->email,
                    'phone' => $this->tenant->phone,
                    'room' => $this->when($this->tenant->relationLoaded('room'), function () {
                        if (!$this->tenant->room) return null;
                        return [
                            'id' => $this->tenant->room->id,
                            'room_number' => $this->tenant->room->room_number,
                            'monthly_rent' => number_format($this->tenant->room->monthly_rent, 2),
                        ];
                    }),
                ];
            }),
        ];
    }
}
