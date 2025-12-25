<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Tenant;
use Carbon\Carbon;

/** @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AdvancedPayment> */
class AdvancedPaymentFactory extends Factory
{
    public function definition(): array
    {
        $tenant = Tenant::inRandomOrder()->first();

        return [
            'tenant_id'   => $tenant ? $tenant->id : null,
            'amount'      => $this->faker->randomFloat(2, 500, 10000),
            'payment_date'=> $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d H:i:s'),
            'method'      => $this->faker->randomElement(['cash','gcash','bank']),
            'receipt_no'  => strtoupper($this->faker->bothify('ADV-######')),
            'note'        => $this->faker->optional()->sentence(4),
            'status'      => $this->faker->randomElement(['pending','completed','refunded']),
            'created_at'  => Carbon::now(),
            'updated_at'  => null,
        ];
    }
}
