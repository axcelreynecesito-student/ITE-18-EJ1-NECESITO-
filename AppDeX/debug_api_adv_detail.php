<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\AdvancedPaymentController;

$controller = new AdvancedPaymentController();
$request = Request::create('/api/advanced-payments', 'GET');
$response = $controller->index($request);
$data = json_decode($response->getContent(), true);

print_r($data['data'][0] ?? 'No data');
