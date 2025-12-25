<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\Invoice;
use Carbon\Carbon;
use DB;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = Tenant::with('room')->where('active',1)->get();
        
        if ($tenants->count() == 0) {
            return; // No tenants to create invoices for
        }

        DB::beginTransaction();
        
        // Create invoices for current month for all active tenants
        $month = Carbon::now()->month;
        $year  = Carbon::now()->year;
        
        foreach ($tenants as $t) {
            $total = $t->room ? $t->room->monthly_rent : 0;
            Invoice::firstOrCreate(
                ['tenant_id'=>$t->id,'period_month'=>$month,'period_year'=>$year],
                ['total_amount'=>$total,'total_amount_payable'=>$total,'due_date'=>Carbon::now()->addDays(7),'status'=>'unpaid']
            );
        }
        
        // Generate strictly 5 additional invoices for past months
        $attempts = 0;
        $created = 0;
        
        // We want to create historical data without clashing with the current month's invoices created above
        while ($created < 5 && $attempts < 20) {
            $attempts++;
            
            // Pick a random tenant
            $tenant = $tenants->random();
            if (!$tenant) continue;
            
            // Pick a random month in the past (1 to 12 months ago)
            $date = Carbon::now()->subMonths(rand(1, 12));
            
            // Check if invoice already exists for this tenant/period
            $exists = Invoice::where('tenant_id', $tenant->id)
                ->where('period_month', $date->month)
                ->where('period_year', $date->year)
                ->exists();
                
            if (!$exists) {
                Invoice::create([
                    'tenant_id' => $tenant->id,
                    'period_month' => $date->month,
                    'period_year' => $date->year,
                    'total_amount' => $tenant->room ? $tenant->room->monthly_rent : 0,
                    'total_amount_payable' => $tenant->room ? $tenant->room->monthly_rent : 0,
                    'status' => collect(['paid', 'overdue', 'partial'])->random(),
                    'due_date' => $date->copy()->addDays(7),
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
                $created++;
            }
        }
        
        DB::commit();
    }
}
