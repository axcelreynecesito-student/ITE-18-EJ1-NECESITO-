<?php

// Simple API test script
$baseUrl = 'http://localhost:8000/api/v1';

echo "Testing AppDeX API...\n\n";

// Test 1: Health Check
echo "1. Testing Health Check...\n";
$response = file_get_contents($baseUrl . '/health');
$data = json_decode($response, true);
echo "Status: " . ($data['success'] ? 'PASS' : 'FAIL') . "\n";
echo "Message: " . $data['message'] . "\n\n";

// Test 2: Login
echo "2. Testing Login...\n";
$loginData = json_encode([
    'email' => 'admin@example.com',
    'password' => 'password123'
]);

$context = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/json',
        'content' => $loginData
    ]
]);

$response = file_get_contents($baseUrl . '/auth/login', false, $context);
$data = json_decode($response, true);
echo "Status: " . ($data['success'] ? 'PASS' : 'FAIL') . "\n";
echo "Message: " . $data['message'] . "\n";
if (isset($data['data']['token'])) {
    echo "Token: " . $data['data']['token'] . "\n";
}
echo "\n";

// Test 3: Dashboard Stats
echo "3. Testing Dashboard Stats...\n";
$response = file_get_contents($baseUrl . '/dashboard/stats');
$data = json_decode($response, true);
echo "Status: " . ($data['success'] ? 'PASS' : 'FAIL') . "\n";
echo "Message: " . ($data['message'] ?? 'No message') . "\n\n";

// Test 4: List Rooms
echo "4. Testing List Rooms...\n";
$response = file_get_contents($baseUrl . '/rooms');
$data = json_decode($response, true);
echo "Status: " . ($data['success'] ? 'PASS' : 'FAIL') . "\n";
echo "Message: " . ($data['message'] ?? 'No message') . "\n";
if (isset($data['data'])) {
    echo "Rooms count: " . count($data['data']) . "\n";
}
echo "\n";

echo "API testing completed!\n";
