<?php
require 'vendor/autoload.php';

$key = 'dx1uGjd15m81n1vz7w9mylzDKBBrfLdL5blsdfMN3pgeLmQs';
$secret = 'a23hXEm2X4DxLx0x5pZmkjMDN83luDPPuptsbqNaZlkA4A596c0AReyU6Eb9tzFx';

echo "Testing M-Pesa Token Endpoint...\n";
echo "================================\n\n";

// Test 1: Basic Connection Test
echo "1. Testing basic cURL to sandbox.safaricom.co.ke...\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://sandbox.safaricom.co.ke/");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
if ($error) {
    echo "cURL Error: $error\n";
} else {
    echo "Connection OK\n";
}
echo "\n";

// Test 2: Token Request
echo "2. Testing OAuth Token Request...\n";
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
$error = curl_error($ch);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Content-Type: $contentType\n";
if ($error) {
    echo "cURL Error: $error\n";
} else {
    echo "Response (first 500 chars):\n";
    echo substr($response, 0, 500) . "\n";
}
