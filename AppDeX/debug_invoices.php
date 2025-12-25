<?php

use App\Models\Invoice;
use App\Models\Tenant;
use Illuminate\Support\Facades\Log;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Checking Invoices...\n";

try {
    $count = Invoice::count();
    echo "Total Invoices in DB: $count\n";

    $invoices = Invoice::with(['tenant.room'])
        ->orderBy('created_at', 'desc')
        ->get();

    echo "Retrieved " . $invoices->count() . " invoices via Eloquent.\n";

    if ($invoices->count() > 0) {
        $first = $invoices->first();
        echo "First Invoice ID: " . $first->id . "\n";
        echo "Tenant: " . ($first->tenant ? $first->tenant->full_name : 'NULL') . "\n";
        
        // Test mapping
        $mapped = $invoices->map(function ($invoice) {
             $status = $invoice->status;
             if (!in_array($status, ['paid', 'partial']) && $invoice->due_date && $invoice->due_date < now()) {
                $status = 'overdue';
             }
             return [
                'id' => $invoice->id,
                'status' => $status
             ];
        });
        echo "Mapped successfully.\n";
    }

} catch (
Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}

