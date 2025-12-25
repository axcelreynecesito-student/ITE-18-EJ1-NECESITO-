<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\Payment;
use App\Models\Invoice;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        // Pay some existing invoices to generate data
        $invoices = Invoice::where('status', '!=', 'paid')->take(10)->get();
        
        foreach ($invoices as $inv) {
            Payment::create([
                'invoice_id' => $inv->id,
                'amount' => $inv->total_amount_payable, // Pay in full
                'payment_date' => now(),
                'period_month' => $inv->period_month,
                'method' => 'cash',
                'receipt_no' => 'RCPT-' . strtoupper(uniqid()),
                'note' => 'Seeded payment',
                'status' => 'completed',
            ]);
            
            $inv->update(['status' => 'paid']);
        }
        
        // Generate strictly 5 payments using factory
        Payment::factory()->count(5)->create();
    }
}
