<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;

function testEndpoint($controllerClass, $method, $uri) {
    try {
        $controller = new $controllerClass();
        $request = Request::create($uri, 'GET');
        $response = $controller->$method($request);
        $content = $response->getContent();
        $data = json_decode($content, true);
        
        $count = isset($data['data']) ? count($data['data']) : 'N/A';
        echo "Endpoint $uri: Success (Count: $count)\n";
        
        // Print first item to check structure
        if ($count > 0 && is_array($data['data'])) {
             // print_r($data['data'][0]);
        }
        
    } catch (\Exception $e) {
        echo "Endpoint $uri: FAILED - " . $e->getMessage() . "\n";
        echo $e->getTraceAsString() . "\n";
    }
}

echo "Testing Transaction Endpoints...\n";
testEndpoint(InvoiceController::class, 'index', '/api/invoices');
testEndpoint(PaymentController::class, 'index', '/api/payments');

