<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvancedPayment extends Model
{
    /** @use HasFactory<\Database\Factories\AdvancedPaymentFactory> */
    use HasFactory;
    
    protected $fillable = [
        'tenant_id',
        'amount',
        'used_amount',
        'payment_date',
        'method',
        'receipt_no',
        'note',
        'status'
    ];

    protected function casts(): array
    {
        return [
            'payment_date' => 'datetime',
            'amount' => 'decimal:2',
            'used_amount' => 'decimal:2',
        ];
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
