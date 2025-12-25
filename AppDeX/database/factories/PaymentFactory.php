<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Invoice;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        $invoice = Invoice::inRandomOrder()->first() ?? Invoice::factory()->create();
        $paymentDate = $this->faker->dateTimeBetween('-1 year','now');
        
        return [
            'invoice_id' => $invoice->id,
            'amount' => $this->faker->randomFloat(2, 1000, min(6000, $invoice->total_amount_payable)),
            'payment_date' => $paymentDate,
            'period_month' => (int)$paymentDate->format('n'),
            'method' => $this->faker->randomElement(['cash','gcash','bank']),
            'receipt_no' => 'RCP-' . str_pad($this->faker->unique()->numberBetween(1, 999999), 6, '0', STR_PAD_LEFT),
            'note' => $this->faker->optional(0.6)->sentence(3),
            'status' => $this->faker->randomElement(['completed', 'pending', 'failed']),
        ];
    }
}
