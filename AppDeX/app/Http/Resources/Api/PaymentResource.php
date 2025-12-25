<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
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
            'amount' => $this->amount,
            'payment_date' => $this->payment_date->format('Y-m-d H:i:s'),
            'period_month' => $this->period_month,
            'method' => $this->method,
            'receipt_no' => $this->receipt_no,
            'note' => $this->note,
            'status' => $this->status,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'invoice' => $this->whenLoaded('invoice', function () {
                return [
                    'id' => $this->invoice->id,
                    'period_month' => $this->invoice->period_month,
                    'period_year' => $this->invoice->period_year,
                    'total_amount' => number_format($this->invoice->total_amount, 2),
                    'total_amount_payable' => number_format($this->invoice->total_amount_payable, 2),
                    'status' => $this->invoice->status,
                    'due_date' => $this->invoice->due_date->format('Y-m-d'),
                    'tenant' => $this->when($this->invoice->relationLoaded('tenant'), function () {
                        return [
                            'id' => $this->invoice->tenant->id,
                            'full_name' => $this->invoice->tenant->full_name,
                            'email' => $this->invoice->tenant->email,
                            'phone' => $this->invoice->tenant->phone,
                            'room' => $this->when($this->invoice->tenant->relationLoaded('room'), function () {
                                return [
                                    'id' => $this->invoice->tenant->room->id,
                                    'room_number' => $this->invoice->tenant->room->room_number,
                                    'monthly_rent' => number_format($this->invoice->tenant->room->monthly_rent, 2),
                                ];
                            }),
                        ];
                    }),
                ];
            }),
        ];
    }
}
