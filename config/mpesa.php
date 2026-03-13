<?php

return [
    /*
    |--------------------------------------------------------------------------
    | M-Pesa Environment
    |--------------------------------------------------------------------------
    |
    | Set to 'sandbox' for testing or 'production' for live transactions
    |
    */
    'env' => env('MPESA_ENV', 'sandbox'),

    /*
    |--------------------------------------------------------------------------
    | Base URLs
    |--------------------------------------------------------------------------
    |
    | Safaricom Daraja API base URLs for sandbox and production
    |
    */
    'base_url' => [
        'sandbox' => 'https://sandbox.safaricom.co.ke',
        'production' => 'https://api.safaricom.co.ke',
    ],

    /*
    |--------------------------------------------------------------------------
    | Consumer Credentials
    |--------------------------------------------------------------------------
    |
    | Your Daraja API consumer key and secret from Safaricom
    |
    */
    'consumer_key' => env('MPESA_CONSUMER_KEY'),
    'consumer_secret' => env('MPESA_CONSUMER_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | Business Shortcode
    |--------------------------------------------------------------------------
    |
    | Your M-Pesa business shortcode (Till Number or Paybill Number)
    |
    */
    'shortcode' => env('MPESA_BUSINESS_SHORTCODE'),

    /*
    |--------------------------------------------------------------------------
    | Passkey
    |--------------------------------------------------------------------------
    |
    | Your M-Pesa passkey from Safaricom developer portal
    |
    */
    'passkey' => env('MPESA_PASSKEY'),

    /*
    |--------------------------------------------------------------------------
    | Callback URL
    |--------------------------------------------------------------------------
    |
    | URL where M-Pesa will send payment callbacks
    |
    */
    'callback_url' => env('MPESA_CALLBACK_URL'),

    /*
    |--------------------------------------------------------------------------
    | Transaction Type
    |--------------------------------------------------------------------------
    |
    | Transaction type for STK Push
    | Common options: 'CustomerPayBillOnline', 'CustomerBuyGoodsOnline'
    |
    */
    'transaction_type' => env('MPESA_TRANSACTION_TYPE', 'CustomerPayBillOnline'),

    /*
    |--------------------------------------------------------------------------
    | API Endpoints
    |--------------------------------------------------------------------------
    |
    | Daraja API endpoints
    |
    */
    'endpoints' => [
        'oauth' => '/oauth/v1/generate?grant_type=client_credentials',
        'stk_push' => '/mpesa/stkpush/v1/processrequest',
        'query' => '/mpesa/stkpushquery/v1/query',
        'callback' => '/mpesa/stkpushcallback/v1/submit',
    ],

    /*
    |--------------------------------------------------------------------------
    | STK API Key
    |--------------------------------------------------------------------------
    |
    | API key for authenticating STK Push requests
    |
    */
    'stk_api_key' => env('STK_API_KEY'),
];
