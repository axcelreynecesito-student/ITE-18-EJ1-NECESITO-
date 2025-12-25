<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\AdvancedPayment;
use Carbon\Carbon;

class AdvancedPaymentSeeder extends Seeder
{
    public function run(): void
    {
        // A few explicit sample advanced payments (refer by tenant full_name)
        $samples = [
            ['tenant'=>'Juan Dela Cruz','amount'=>5000.00,'payment_date'=>'2025-02-02 10:00:00','method'=>'gcash','receipt_no'=>'ADV-202502-001','note'=>'Advance for March','status'=>'completed'],
            ['tenant'=>'Maria Santos'   ,'amount'=>2000.00,'payment_date'=>'2025-01-15 09:30:00','method'=>'cash','receipt_no'=>'ADV-202501-002','note'=>'Partial advance','status'=>'completed'],
            ['tenant'=>'Pedro Reyes'    ,'amount'=>3000.00,'payment_date'=>'2025-03-10 12:20:00','method'=>'bank','receipt_no'=>'ADV-202503-003','note'=>'Advance credit','status'=>'completed'],
            ['tenant'=>'Ana Lopez'      ,'amount'=>1500.00,'payment_date'=>'2025-04-01 08:45:00','method'=>'cash','receipt_no'=>'ADV-202504-004','note'=>'Security deposit (kept)','status'=>'completed'],
            ['tenant'=>'Mark Villanueva','amount'=>1000.00,'payment_date'=>'2025-06-02 11:11:00','method'=>'gcash','receipt_no'=>'ADV-202506-005','note'=>'Prepay part','status'=>'pending'],
        ];

        foreach ($samples as $s) {
            $tenant = Tenant::where('full_name', $s['tenant'])->first();
            if (! $tenant) continue;

            AdvancedPayment::updateOrCreate(
                [
                    'tenant_id' => $tenant->id,
                    'receipt_no' => $s['receipt_no']
                ],
                [
                    'amount' => $s['amount'],
                    'payment_date' => Carbon::parse($s['payment_date'])->toDateTimeString(),
                    'method' => $s['method'],
                    'note' => $s['note'],
                    'status' => $s['status'],
                    'created_at' => Carbon::parse($s['payment_date'])->toDateTimeString(),
                    'updated_at' => null,
                ]
            );
        }

        // Generate at least 15 advanced payments using the factory
        $advancedPaymentCount = AdvancedPayment::count();
        $needed = max(0, 15 - $advancedPaymentCount);
        
        if ($needed > 0) {
            AdvancedPayment::factory()->count($needed)->create();
        }
    }
}
