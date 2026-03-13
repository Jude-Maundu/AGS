<?php
// Simulate M-Pesa callback to test the endpoint
$testCallback = [
    "Body" => [
        "stkCallback" => [
            "MerchantRequestID" => "12345",
            "CheckoutRequestID" => "ws_CO_13012023123456789",
            "ResultCode" => 0,
            "ResultDesc" => "The service request has been processed successfully.",
            "CallbackMetadata" => [
                "Item" => [
                    [
                        "Name" => "Amount",
                        "Value" => 5000
                    ],
                    [
                        "Name" => "MpesaReceiptNumber",
                        "Value" => "LHG31AL645"
                    ],
                    [
                        "Name" => "TransactionDate",
                        "Value" => "20230113123456"
                    ],
                    [
                        "Name" => "PhoneNumber",
                        "Value" => "254712345678"
                    ]
                ]
            ]
        ]
    ]
];

require 'vendor/autoload.php';
require 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Create request
$request = Illuminate\Http\Request::create(
    '/api/mpesa/callback',
    'POST',
    [],
    [],
    [],
    ['CONTENT_TYPE' => 'application/json'],
    json_encode($testCallback)
);

try {
    $response = $kernel->handle($request);
    echo "Response Status: " . $response->getStatusCode() . "\n";
    echo "Response Body: " . $response->getContent() . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
