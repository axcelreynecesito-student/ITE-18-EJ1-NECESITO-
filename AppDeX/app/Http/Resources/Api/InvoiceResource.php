<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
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
            'period_month' => $this->period_month,
            'period_year' => $this->period_year,
            'total_amount' => $this->total_amount,
            'total_amount_payable' => $this->total_amount_payable,
            'status' => $this->status,
            'due_date' => $this->due_date->format('Y-m-d'),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'tenant' => $this->whenLoaded('tenant', function () {
                return [
                    'id' => $this->tenant->id,
                    'full_name' => $this->tenant->full_name,
                    'email' => $this->tenant->email,
                    'phone' => $this->tenant->phone,
                    'room' => $this->when($this->tenant->relationLoaded('room'), function () {
                        return [
                            'id' => $this->tenant->room->id,
                            'room_number' => $this->tenant->room->room_number,
                            'monthly_rent' => $this->tenant->room->monthly_rent,
                        ];
                    }),
                ];
            }),
            'payments' => $this->whenLoaded('payments', function () {
                return $this->payments->map(function ($payment) {
                    return [
                        'id' => $payment->id,
                        'amount' => $payment->amount,
                        'payment_date' => $payment->payment_date->format('Y-m-d H:i:s'),
                        'method' => $payment->method,
                        'status' => $payment->status,
                        'receipt_no' => $payment->receipt_no,
                    ];
                });
            }),
            'is_overdue' => $this->due_date < now() && $this->status !== 'paid',
            'days_overdue' => $this->due_date < now() && $this->status !== 'paid' 
                ? now()->diffInDays($this->due_date) 
                : 0,
        ];
    }
}
