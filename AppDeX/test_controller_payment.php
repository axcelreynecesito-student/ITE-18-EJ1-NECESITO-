<?php

use App\Http\Controllers\PaymentController;
use App\Http\Requests\Api\StorePaymentRequest;
use App\Models\Invoice;
use App\Models\Tenant;
use App\Models\Room;
use Illuminate\Support\Facades\DB;
use Illuminate\Container\Container;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__."/bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing Payment Controller Logic...\n";

DB::beginTransaction();

try {
    // 1. Setup
    $room = Room::first() ?? Room::factory()->create();
    $tenant = Tenant::create([
        'full_name' => 'Controller Test',
        'room_id' => $room->id,
        'status' => 'active',
        'active' => true
    ]);
    
    $invoice = Invoice::create([
        'tenant_id' => $tenant->id,
        'period_month' => 12,
        'period_year' => 2025,
        'total_amount' => 500,
        'total_amount_payable' => 500,
        'due_date' => '2025-12-31',
        'status' => 'unpaid'
    ]);

    echo "Invoice ID: {$invoice->id}\n";

    // 2. Simulate Request
    $data = [
        'invoice_id' => $invoice->id,
        'amount' => 500,
        'payment_date' => '2025-12-15',
        'method' => 'cash',
        'status' => 'completed',
        // 'period_month' is MISSING intentionally to test auto-calculation
    ];

    $request = new StorePaymentRequest();
    $request->merge($data);
    
    // Manually bind the request to the container and validate
    $request->setContainer($app);
    $validator = $app['validator']->make($data, $request->rules());
    
    if ($validator->fails()) {
        echo "Validation Failed:\n";
        print_r($validator->errors()->toArray());
        exit(1);
    }

    $request->setValidator($validator);

    // 3. Call Controller
    $controller = new PaymentController();
    $response = $controller->store($request);

    echo "Response Status: " . $response->getStatusCode() . "\n";
    $content = json_decode($response->getContent(), true);
    
    if ($response->getStatusCode() === 201) {
        echo "Success: " . $content['message'] . "\n";
        echo "Payment Period Month: " . $content['data']['period_month'] . "\n";
    } else {
        echo "Failed: " . ($content['message'] ?? 'Unknown error') . "\n";
        print_r($content);
    }

} catch (\Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
} finally {
    DB::rollBack();
}
