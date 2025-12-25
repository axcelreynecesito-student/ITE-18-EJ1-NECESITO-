<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;
    protected $fillable = ['tenant_id','period_month','period_year','total_amount','total_amount_payable','status','due_date'];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'total_amount' => 'decimal:2',
            'total_amount_payable' => 'decimal:2',
        ];
    }

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function room()   { return $this->hasOneThrough(Room::class, Tenant::class, 'id', 'id', 'tenant_id', 'room_id'); }
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments(){ return $this->hasMany(Payment::class); }

    /**
     * Get total amount paid (only from completed payments)
     *
     * @return float
     */
    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments()
            ->where('status', 'completed')
            ->sum('amount');
    }

    /**
     * Get remaining balance
     *
     * @return float
     */
    public function getRemainingBalanceAttribute(): float
    {
        return max(0, $this->total_amount_payable - $this->total_paid);
    }

    /**
     * Check if invoice is fully paid
     *
     * @return bool
     */
    public function isFullyPaid(): bool
    {
        return $this->remaining_balance <= 0;
    }

    /**
     * Check if invoice is partially paid
     *
     * @return bool
     */
    public function isPartiallyPaid(): bool
    {
        return $this->total_paid > 0 && !$this->isFullyPaid();
    }
}
