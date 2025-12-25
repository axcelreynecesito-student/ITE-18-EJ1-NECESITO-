<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'invoice_id',
        'amount',
        'payment_date',
        'period_month',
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
        ];
    }
    
    public function tenant() 
    { 
        return $this->hasOneThrough(Tenant::class, Invoice::class, 'id', 'id', 'invoice_id', 'tenant_id'); 
    }
    
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
