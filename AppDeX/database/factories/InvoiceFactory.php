<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Tenant;
use Carbon\Carbon;

class InvoiceFactory extends Factory
{
    public function definition(): array
    {
        $tenant = Tenant::inRandomOrder()->first() ?? Tenant::factory()->create();
        $roomRent = $tenant->room ? $tenant->room->monthly_rent : $this->faker->randomFloat(2,2500,6000);
        $dt = $this->faker->dateTimeBetween('-1 year', 'now');
        return [
            'tenant_id' => $tenant->id,
            'period_month' => (int)$dt->format('n'),
            'period_year' => (int)$dt->format('Y'),
            'total_amount' => $roomRent,
            'total_amount_payable' => $roomRent,
            'status' => $this->faker->randomElement(['unpaid', 'partial', 'paid', 'overdue']),
            'due_date' => Carbon::parse($dt)->addDays(7)->toDateString(),
        ];
    }
}
