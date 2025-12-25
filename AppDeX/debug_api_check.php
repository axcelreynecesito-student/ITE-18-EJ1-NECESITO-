<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;

function testEndpoint($controllerClass, $method, $uri) {
    try {
        $controller = new $controllerClass();
        $request = Request::create($uri, 'GET');
        $response = $controller->$method($request);
        $content = $response->getContent();
        $data = json_decode($content, true);
        
        $count = isset($data['data']) ? count($data['data']) : 'N/A';
        echo "Endpoint $uri: Success (Count: $count)\n";
    } catch (\Exception $e) {
        echo "Endpoint $uri: FAILED - " . $e->getMessage() . "\n";
    }
}

echo "Testing API Endpoints...\n";
testEndpoint(RoomController::class, 'index', '/api/rooms');
testEndpoint(TenantController::class, 'index', '/api/tenants');

