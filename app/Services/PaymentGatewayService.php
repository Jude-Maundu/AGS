<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentGatewayService
{
    private $baseUrl;
    private $businessShortCode;
    private $passkey;
    private $callbackUrl;
    private $mpesaService;

    public function __construct(MpesaService $mpesaService)
    {
        $env = config('mpesa.env', 'sandbox');
        $this->baseUrl = config("mpesa.base_url.{$env}");
        $this->businessShortCode = config('mpesa.shortcode');
        $this->passkey = config('mpesa.passkey');
        $this->callbackUrl = config('mpesa.callback_url');
        $this->mpesaService = $mpesaService;
    }

    /**
     * Check if M-Pesa is properly configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->businessShortCode) && !empty($this->baseUrl);
    }

    /**
     * Get access token from Daraja using MpesaService
     */
    public function getAccessToken(): ?string
    {
        try {
            // Use MpesaService's getAccessToken which works reliably
            $reflection = new \ReflectionClass($this->mpesaService);
            $method = $reflection->getMethod('getAccessToken');
            $method->setAccessible(true);
            return $method->invoke($this->mpesaService);
        } catch (\Exception $e) {
            Log::error('Failed to get M-Pesa access token', [
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Initiate STK push for M-Pesa payment
     * 
     * @param string $phoneNumber Phone number in format 254XXXXXXXXX
     * @param float $amount Amount to charge
     * @param string $accountReference Account reference (usually invoice number)
     * @param string $transactionDesc Transaction description
     * @param string $partyA Your business short code or till number
     * 
     * @return array Response with CheckoutRequestID or error
     */
    public function initiateSTKPush(
        string $phoneNumber,
        float $amount,
        string $accountReference = '',
        string $transactionDesc = 'Payment',
        string $partyA = null
    ): array {
        try {
            if (!$this->isConfigured()) {
                return [
                    'success' => false,
                    'message' => 'M-Pesa not configured',
                ];
            }

            $token = $this->getAccessToken();
            if (!$token) {
                return [
                    'success' => false,
                    'message' => 'Failed to get access token',
                ];
            }

            $partyA = $partyA ?? $this->businessShortCode;
            $timestamp = now()->format('YmdHis');
            $password = base64_encode($this->businessShortCode . $this->passkey . $timestamp);

            $payload = [
                'BusinessShortCode' => $this->businessShortCode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => intval($amount),
                'PartyA' => $phoneNumber,
                'PartyB' => $this->businessShortCode,
                'PhoneNumber' => $phoneNumber,
                'CallBackURL' => $this->callbackUrl,
                'AccountReference' => $accountReference,
                'TransactionDesc' => $transactionDesc,
            ];

            Log::info('Initiating STK Push', [
                'phone' => $phoneNumber,
                'amount' => $amount,
                'account_ref' => $accountReference,
            ]);

            $response = Http::withToken($token)
                ->post($this->baseUrl . '/mpesa/stkpush/v1/processrequest', $payload);

            $result = $response->json();

            if ($response->successful() && isset($result['CheckoutRequestID'])) {
                Log::info('STK Push initiated successfully', [
                    'checkoutRequestID' => $result['CheckoutRequestID'],
                ]);

                return [
                    'success' => true,
                    'checkoutRequestID' => $result['CheckoutRequestID'],
                    'responseCode' => $result['ResponseCode'] ?? '',
                    'responseDescription' => $result['ResponseDescription'] ?? '',
                ];
            }

            Log::error('STK Push failed', [
                'status' => $response->status(),
                'response' => $result,
            ]);

            return [
                'success' => false,
                'message' => $result['ResponseDescription'] ?? 'STK Push failed',
                'responseCode' => $result['ResponseCode'] ?? '',
            ];
        } catch (\Exception $e) {
            Log::error('Exception during STK Push', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Query payment status from Daraja
     * 
     * @param string $checkoutRequestID The checkout request ID from STK push
     * 
     * @return array Status information
     */
    public function queryPaymentStatus(string $checkoutRequestID): array
    {
        try {
            if (!$this->isConfigured()) {
                return [
                    'success' => false,
                    'message' => 'M-Pesa not configured',
                ];
            }

            $token = $this->getAccessToken();
            if (!$token) {
                return [
                    'success' => false,
                    'message' => 'Failed to get access token',
                ];
            }

            $timestamp = now()->format('YmdHis');
            $password = base64_encode($this->businessShortCode . $this->passkey . $timestamp);

            $payload = [
                'BusinessShortCode' => $this->businessShortCode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'CheckoutRequestID' => $checkoutRequestID,
            ];

            Log::info('Querying payment status', [
                'checkoutRequestID' => $checkoutRequestID,
            ]);

            $response = Http::withToken($token)
                ->timeout(15)
                ->post($this->baseUrl . '/mpesa/stkpushquery/v1/query', $payload);

            $result = $response->json();

            if ($response->successful()) {
                $responseCode = $result['ResponseCode'] ?? '';
                $resultCode = $result['ResultCode'] ?? '';

                // Check the result details
                if ($resultCode === '0') {
                    // Payment completed
                    Log::info('Payment completed', [
                        'checkoutRequestID' => $checkoutRequestID,
                        'mpesaCode' => $result['MpesaReceiptNumber'] ?? 'N/A',
                    ]);

                    return [
                        'success' => true,
                        'status' => 'completed',
                        'mpesa_code' => $result['MpesaReceiptNumber'] ?? '',
                        'result_code' => $resultCode,
                    ];
                } else {
                    // Payment not completed yet or failed
                    Log::info('Payment not completed', [
                        'checkoutRequestID' => $checkoutRequestID,
                        'resultCode' => $resultCode,
                        'resultDesc' => $result['ResultDesc'] ?? '',
                    ]);

                    return [
                        'success' => true,
                        'status' => 'pending',
                        'result_code' => $resultCode,
                        'message' => $result['ResultDesc'] ?? 'Payment pending',
                    ];
                }
            }

            Log::error('Query payment status failed', [
                'checkoutRequestID' => $checkoutRequestID,
                'status' => $response->status(),
                'response' => $result,
            ]);

            return [
                'success' => false,
                'status' => 'failed',
                'message' => $result['ResultDesc'] ?? 'Query failed',
                'result_code' => $result['ResultCode'] ?? '',
            ];
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::warning('Timeout querying payment status', [
                'checkoutRequestID' => $checkoutRequestID,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => true,
                'status' => 'pending',
                'message' => 'Request timeout - payment may still be processing',
            ];
        } catch (\Exception $e) {
            Log::error('Exception during payment status query', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 'error',
                'message' => 'Exception: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Send B2C payment (refund)
     * 
     * @param string $phoneNumber Phone number
     * @param float $amount Amount to refund
     * @param string $description Reason for payment
     * 
     * @return array Response status
     */
    public function sendB2CPayment(
        string $phoneNumber,
        float $amount,
        string $description = 'Refund'
    ): array {
        try {
            if (!$this->isConfigured()) {
                return [
                    'success' => false,
                    'message' => 'M-Pesa not configured',
                ];
            }

            $token = $this->getAccessToken();
            if (!$token) {
                return [
                    'success' => false,
                    'message' => 'Failed to get access token',
                ];
            }

            $payload = [
                'InitiatorName' => 'testapi',
                'SecurityCredential' => 'YOUR_CREDENTIAL_HERE',
                'CommandID' => 'BusinessPayment',
                'Amount' => intval($amount),
                'PartyA' => $this->businessShortCode,
                'PartyB' => $phoneNumber,
                'Remarks' => $description,
                'QueueTimeOutURL' => $this->callbackUrl,
                'ResultURL' => $this->callbackUrl,
                'Occasion' => 'Refund',
            ];

            $response = Http::withToken($token)
                ->post($this->baseUrl . '/mpesa/b2c/v3/paymentrequest', $payload);

            return $response->successful() ? [
                'success' => true,
                'data' => $response->json(),
            ] : [
                'success' => false,
                'message' => 'B2C payment failed',
                'error' => $response->json(),
            ];
        } catch (\Exception $e) {
            Log::error('B2C Payment Error', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
