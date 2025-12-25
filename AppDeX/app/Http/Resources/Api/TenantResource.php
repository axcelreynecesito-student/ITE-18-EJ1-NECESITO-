<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TenantResource extends JsonResource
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
            'full_name' => $this->full_name,
            'phone' => $this->phone,
            'email' => $this->email,
            'status' => $this->status,
            'active' => $this->active,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'room' => $this->whenLoaded('room', function () {
                return [
                    'id' => $this->room->id,
                    'room_number' => $this->room->room_number,
                    'monthly_rent' => $this->room->monthly_rent,
                    'capacity' => $this->room->capacity,
                ];
            }),
            'invoices' => $this->whenLoaded('invoices', function () {
                return $this->invoices->map(function ($invoice) {
                    return [
                        'id' => $invoice->id,
                        'period_month' => $invoice->period_month,
                        'period_year' => $invoice->period_year,
                        'total_amount' => $invoice->total_amount,
                        'total_amount_payable' => $invoice->total_amount_payable,
                        'status' => $invoice->status,
                        'due_date' => $invoice->due_date->format('Y-m-d'),
                    ];
                });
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
        ];
    }
}
