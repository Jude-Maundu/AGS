<?php
require 'vendor/autoload.php';

// Load environment
$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$key = env('MPESA_CONSUMER_KEY');
$secret = env('MPESA_CONSUMER_SECRET');

echo "Testing M-Pesa Token Endpoint\n";
echo "==============================\n\n";
echo "Consumer Key: " . (strpos($key, 'dx1u') === 0 ? "✓ Loaded" : "✗ Missing") . "\n";
echo "Consumer Secret: " . (strlen($secret) > 20 ? "✓ Loaded" : "✗ Missing") . "\n\n";

// Test OAuth token
echo "Requesting OAuth Token...\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_USERPWD, "$key:$secret");
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Status: $httpCode\n";
echo "Content-Type: $contentType\n";

if ($httpCode === 200) {
    $data = json_decode($response, true);
    echo "\n✓ SUCCESS! Token received:\n";
    echo "Access Token: " . substr($data['access_token'] ?? '', 0, 50) . "...\n";
} else {
    echo "\n✗ FAILED\n";
    echo "Response (first 300 chars):\n";
    echo substr($response, 0, 300) . "\n";
    echo "\nCURL Error: $error\n";
}
