<?php

use Illuminate\Http\Request;
use Illuminate\Contracts\Http\Kernel;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);

// Function to test an endpoint
function testEndpoint($uri, $kernel) {
    echo "Testing $uri ... ";
    try {
        $response = $kernel->handle(
            Request::create($uri, 'GET')
        );
        
        if ($response->getStatusCode() == 200) {
            echo "OK (200)\n";
            // echo substr($response->getContent(), 0, 100) . "...\n";
        } else {
            echo "FAILED (" . $response->getStatusCode() . ")\n";
            echo "Error: " . $response->getContent() . "\n";
        }
    } catch (Exception $e) {
        echo "EXCEPTION: " . $e->getMessage() . "\n";
    }
}

// Mock a user if needed (Middleware might block this test if not authenticated)
// For now, let's just see if we hit middleware redirection or 500 error
// Note: This script runs outside standard auth context, so we expect 401 or redirect if auth is working
// But we want to check for 500 errors specifically.

testEndpoint('/api/rooms', $kernel);
testEndpoint('/api/tenants', $kernel);
testEndpoint('/api/payments', $kernel);
testEndpoint('/api/advanced-payments', $kernel);

