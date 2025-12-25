<?php

use App\Models\Invoice;
use App\Models\Tenant;
use App\Models\Room;
use App\Models\Payment;
use App\Http\Controllers\InvoiceController;
use Illuminate\Http\Request;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Starting User Flow Simulation...\n";

// 1. Create Tenant
$room = Room::first();
$tenant = Tenant::create([
    'full_name' => 'Flow Test User',
    'room_id' => $room->id,
    'status' => 'active',
    'active' => true,
    'email' => 'flow@test.com',
    'phone' => '123'
]);
echo "Created Tenant: {$tenant->id}\n";

// 2. Create Invoice
$invoice = Invoice::create([
    'tenant_id' => $tenant->id,
    'period_month' => 12,
    'period_year' => 2025,
    'total_amount' => 1000,
    'total_amount_payable' => 1000,
    'due_date' => '2025-12-31',
    'status' => 'unpaid'
]);
echo "Created Invoice: {$invoice->id} (Status: {$invoice->status})\n";

// 3. Check View Data (Unpaid)
$controller = new InvoiceController();
$view = $controller->view();
$data = $view->getData();
$invoices = $data['invoices'];
$found = $invoices->firstWhere('id', $invoice->id);

if ($found) {
    echo "View Check 1: Invoice found in list. Status: {$found['status']}\n";
} else {
    echo "View Check 1: Invoice NOT found in list!\n";
}

// 4. Create Payment
Payment::create([
    'invoice_id' => $invoice->id,
    'amount' => 1000,
    'payment_date' => now(),
    'period_month' => 12,
    'method' => 'cash',
    'status' => 'completed'
]);

// Manually trigger the update logic that PaymentController does
$invoice->update(['status' => 'paid']);
$invoice->refresh();
echo "Paid Invoice. New DB Status: {$invoice->status}\n";

// 5. Check View Data (Paid)
$view = $controller->view();
$data = $view->getData();
$invoices = $data['invoices'];
$found = $invoices->firstWhere('id', $invoice->id);

if ($found) {
    echo "View Check 2: Invoice found in list. Status: {$found['status']}\n";
} else {
    echo "View Check 2: Invoice NOT found in list!\n";
}

// Cleanup
$invoice->payments()->delete();
$invoice->delete();
$tenant->delete();
echo "Cleanup complete.\n";

