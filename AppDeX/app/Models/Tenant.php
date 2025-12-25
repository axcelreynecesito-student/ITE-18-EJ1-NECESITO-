<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tenant extends Model
{
    use HasFactory;
    protected $fillable = ['full_name','phone','email','room_id','status','active'];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function room() { return $this->belongsTo(Room::class); }
    public function invoices() { return $this->hasMany(Invoice::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function advancedPayments()
    {
        return $this->hasMany(AdvancedPayment::class);
    }
}
