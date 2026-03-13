<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Http;

// Load env
$consumerKey = env('MPESA_CONSUMER_KEY');
$consumerSecret = env('MPESA_CONSUMER_SECRET');
$environment = env('MPESA_ENV', 'sandbox');

echo "M-Pesa Configuration Test\n";
echo "==========================\n";
echo "Consumer Key: " . ($consumerKey ? substr($consumerKey, 0, 10) . '...' : 'NOT SET') . "\n";
echo "Consumer Secret: " . ($consumerSecret ? substr($consumerSecret, 0, 10) . '...' : 'NOT SET') . "\n";
echo "Environment: $environment\n";

$environmentUrl = $environment === 'production' 
    ? 'https://api.safaricom.co.ke' 
    : 'https://sandbox.safaricom.co.ke';

echo "Environment URL: $environmentUrl\n\n";

echo "Testing OAuth Token...\n";

try {
    $response = Http::withBasicAuth($consumerKey, $consumerSecret)
        ->get($environmentUrl . '/oauth/v1/generate?grant_type=client_credentials');

    echo "Response Status: " . $response->status() . "\n";
    echo "Response Body: " . $response->body() . "\n";
    
    if ($response->successful()) {
        $data = $response->json();
        if (isset($data['access_token'])) {
            echo "\n✓ SUCCESS: Got access token!\n";
            echo "Token: " . substr($data['access_token'], 0, 20) . "...\n";
        } else {
            echo "\n✗ FAILED: No access_token in response\n";
        }
    } else {
        echo "\n✗ FAILED: HTTP Error\n";
    }
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
