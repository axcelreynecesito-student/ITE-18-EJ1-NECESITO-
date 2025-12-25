<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;
    protected $fillable = ['room_number','monthly_rent','capacity','notes'];

    protected function casts(): array
    {
        return [
            'monthly_rent' => 'decimal:2',
            'capacity' => 'integer',
        ];
    }

    public function tenants()
    {
        return $this->hasMany(Tenant::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
