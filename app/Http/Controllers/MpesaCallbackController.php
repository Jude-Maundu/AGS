<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MpesaTransaction;
use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class MpesaCallbackController extends Controller
{
    /**
     * Handle M-Pesa callback response
     * This endpoint receives callbacks from M-Pesa Safaricom API
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handlePaymentCallback(Request $request)
    {
        // Log the full callback for debugging (remove in production)
        Log::info('===== M-PESA CALLBACK RECEIVED =====');
        Log::info('Raw Request Body', [
            'body' => $request->getContent(),
            'headers' => $request->headers->all()
        ]);

        try {
            $body = $request->getContent();
            $data = json_decode($body, true);

            Log::info('Decoded JSON Data', ['data' => $data]);

            // Validate callback structure
            if (empty($data['Body']['stkCallback'])) {
                Log::error('Invalid callback structure', ['data' => $data]);
                return $this->formatResponse(1, 'Invalid callback data');
            }

            $callback = $data['Body']['stkCallback'];
            $checkoutId = $callback['CheckoutRequestID'] ?? null;
            $resultCode = $callback['ResultCode'] ?? null;
            $resultDesc = $callback['ResultDesc'] ?? '';

            Log::info('Extracted Callback Info', [
                'checkout_id' => $checkoutId,
                'result_code' => $resultCode,
                'result_desc' => $resultDesc
            ]);

            // Validate required fields
            if (!$checkoutId || $resultCode === null) {
                Log::error('Missing required callback fields', ['callback' => $callback]);
                return $this->formatResponse(1, 'Missing required fields');
            }

            // Use database transaction to ensure data consistency
            DB::beginTransaction();

            try {
                // Find the M-Pesa transaction with related invoice
                $mpesaTx = MpesaTransaction::with('invoice')
                    ->where('checkout_request_id', $checkoutId)
                    ->lockForUpdate() // Prevent race conditions
                    ->first();

                if (!$mpesaTx) {
                    Log::warning('M-Pesa Transaction not found', [
                        'checkout_id' => $checkoutId,
                        'callback_data' => $callback
                    ]);
                    
                    DB::rollBack();
                    return $this->formatResponse(1, 'Transaction not found');
                }

                // Check if already processed (idempotency) - but allow reprocessing if payment has empty mpesa_code
                $alreadyProcessed = $mpesaTx->status !== 'pending';
                $needsUpdate = false;
                
                if ($alreadyProcessed) {
                    // Check if there's a payment with empty reference that needs updating
                    $existingPayment = Payment::where('invoice_id', $mpesaTx->invoice_id)
                        ->where('amount', $mpesaTx->amount)
                        ->where('payment_method', 'mpesa')
                        ->where('reference', '')
                        ->first();
                    
                    if ($existingPayment && $resultCode == 0) {
                        $needsUpdate = true;
                    } else {
                        Log::info('Transaction already fully processed', [
                            'checkout_id' => $checkoutId,
                            'status' => $mpesaTx->status
                        ]);
                        
                        DB::rollBack();
                        return $this->formatResponse(0, 'Already processed');
                    }
                }

                // Check result code
                if ($resultCode == 0) {
                    // Payment successful - parse metadata
                    $metadata = $this->parseCallbackMetadata($callback);
                    
                    // Validate required metadata
                    if (empty($metadata['mpesa_code'])) {
                        Log::error('Missing M-Pesa receipt number', ['metadata' => $metadata]);
                        
                        DB::rollBack();
                        return $this->formatResponse(1, 'Missing receipt number');
                    }

                    // Mark transaction as completed if not already
                    if (!$alreadyProcessed || $needsUpdate) {
                        $mpesaTx->markAsCompleted($metadata['mpesa_code'], $callback);
                    }

                    // Get invoice
                    $invoice = $mpesaTx->invoice;
                    
                    if (!$invoice) {
                        Log::error('Invoice not found for transaction', [
                            'mpesa_transaction_id' => $mpesaTx->id
                        ]);
                        
                        DB::rollBack();
                        return $this->formatResponse(1, 'Invoice not found');
                    }

                    // Determine payment amount (use callback amount or transaction amount)
                    $paymentAmount = $metadata['amount'] > 0 ? $metadata['amount'] : $mpesaTx->amount;

                    // Check if amount matches (optional validation)
                    if (abs($paymentAmount - $mpesaTx->amount) > 1) {
                        Log::warning('Amount mismatch', [
                            'callback_amount' => $paymentAmount,
                            'transaction_amount' => $mpesaTx->amount
                        ]);
                        // Continue anyway as per business logic
                    }

                    // Check if payment already exists (prevent duplicates)
                    $existingPayment = Payment::where('reference_number', $checkoutId)
                        ->where('payment_method', 'mpesa')
                        ->first();

                    if (!$existingPayment) {
                        // Look for payment with empty reference for this invoice/amount (from polling)
                        $existingPayment = Payment::where('invoice_id', $invoice->id)
                            ->where('amount', $paymentAmount)
                            ->where('payment_method', 'mpesa')
                            ->where('reference', '')
                            ->first();
                    }

                    if ($existingPayment) {
                        // If payment exists but has empty reference, update it with the mpesa_code
                        if (empty($existingPayment->reference)) {
                            $existingPayment->update([
                                'reference' => $metadata['mpesa_code'],
                                'transaction_id' => $metadata['mpesa_code'],
                                'notes' => "M-Pesa payment completed via STK Push. Receipt: {$metadata['mpesa_code']}"
                            ]);
                            
                            Log::info('Payment updated with M-Pesa code', [
                                'payment_id' => $existingPayment->id,
                                'mpesa_code' => $metadata['mpesa_code']
                            ]);
                        } else {
                            Log::info('Payment already exists with correct M-Pesa code', [
                                'existing_payment_id' => $existingPayment->id,
                                'mpesa_code' => $metadata['mpesa_code']
                            ]);
                        }
                        
                        DB::commit();
                        return $this->formatResponse(0, 'Payment already recorded');
                    }

                    // Create payment record
                    $payment = Payment::create([
                        'invoice_id' => $invoice->id,
                        'customer_id' => $invoice->customer_id,
                        'amount' => $paymentAmount,
                        'payment_method' => 'mpesa',
                        'payment_date' => now(),
                        'reference' => $metadata['mpesa_code'],  // Changed from mpesa_code to reference
                        'transaction_id' => $metadata['mpesa_code'],
                        'reference_number' => $checkoutId,
                        'status' => 'completed',
                        'recorded_by' => $mpesaTx->user_id,
                        'notes' => "M-Pesa payment completed via STK Push. Receipt: {$metadata['mpesa_code']}"
                    ]);

                    // Update invoice status and paid amounts
                    $invoice->updatePaymentStatus();

                    // Log successful payment
                    Log::info('Payment recorded successfully', [
                        'payment_id' => $payment->id,
                        'mpesa_code' => $metadata['mpesa_code'],
                        'invoice_id' => $invoice->id,
                        'amount' => $paymentAmount
                    ]);

                    DB::commit();

                    return $this->formatResponse(0, 'Payment received successfully');
                    
                } else {
                    // Payment failed
                    $failureReason = $this->getFailureReason($resultCode, $resultDesc);
                    
                    $mpesaTx->markAsFailed($failureReason, $resultCode, $callback);

                    Log::warning('M-Pesa Payment Failed', [
                        'checkout_id' => $checkoutId,
                        'result_code' => $resultCode,
                        'description' => $resultDesc,
                        'reason' => $failureReason
                    ]);

                    DB::commit();

                    return $this->formatResponse(0, 'Callback received for failed payment');
                }
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e; // Re-throw to be caught by outer catch
            }
            
        } catch (\Exception $e) {
            Log::error('M-Pesa Callback Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return $this->formatResponse(1, 'Error processing callback: ' . $e->getMessage());
        }
    }

    /**
     * Parse callback metadata into usable format
     * 
     * @param array $callback
     * @return array
     */
    private function parseCallbackMetadata(array $callback): array
    {
        $metadata = [
            'mpesa_code' => '',
            'amount' => 0,
            'transaction_date' => null,
            'phone_number' => ''
        ];

        $callbackMetadata = $callback['CallbackMetadata']['Item'] ?? [];

        foreach ($callbackMetadata as $item) {
            $name = $item['Name'] ?? '';
            $value = $item['Value'] ?? '';

            switch ($name) {
                case 'MpesaReceiptNumber':
                    $metadata['mpesa_code'] = $value;
                    break;
                case 'Amount':
                    $metadata['amount'] = (float) $value;
                    break;
                case 'TransactionDate':
                    $metadata['transaction_date'] = $this->formatTransactionDate($value);
                    break;
                case 'PhoneNumber':
                    $metadata['phone_number'] = $value;
                    break;
            }
        }

        return $metadata;
    }

    /**
     * Format M-Pesa transaction date (YYYYMMDDHHMMSS) to DateTime
     * 
     * @param string|null $date
     * @return string|null
     */
    private function formatTransactionDate($date): ?string
    {
        if (!$date) {
            return null;
        }

        try {
            $dateStr = (string) $date;
            if (strlen($dateStr) == 14) {
                return substr($dateStr, 0, 4) . '-' . 
                       substr($dateStr, 4, 2) . '-' . 
                       substr($dateStr, 6, 2) . ' ' . 
                       substr($dateStr, 8, 2) . ':' . 
                       substr($dateStr, 10, 2) . ':' . 
                       substr($dateStr, 12, 2);
            }
        } catch (\Exception $e) {
            Log::warning('Failed to format transaction date', ['date' => $date]);
        }

        return null;
    }

    /**
     * Determine invoice status based on payment
     * 
     * @param Invoice $invoice
     * @param float $totalPaid
     * @return string
     */
    private function determineInvoiceStatus(Invoice $invoice, float $totalPaid): string
    {
        if ($totalPaid >= $invoice->total) {
            return 'paid';
        } elseif ($totalPaid > 0) {
            return 'partial';
        }
        
        return $invoice->status; // Keep original if no change
    }

    /**
     * Get human-readable failure reason from result code
     * 
     * @param int $resultCode
     * @param string $resultDesc
     * @return string
     */
    private function getFailureReason(int $resultCode, string $resultDesc): string
    {
        $reasons = [
            '1032' => 'Transaction cancelled by user',
            '1037' => 'Transaction timeout - user did not enter PIN',
            '2001' => 'Insufficient funds',
            '2006' => 'Invalid amount',
            '2008' => 'Invalid account number',
            '2014' => 'Invalid transaction type',
            '2026' => 'Transaction declined',
            '2044' => 'Duplicate transaction',
            '2046' => 'Transaction limit exceeded',
            '2049' => 'Invalid phone number',
        ];

        return $reasons[(string) $resultCode] ?? $resultDesc;
    }

    /**
     * Format API response
     * 
     * @param int $resultCode
     * @param string $resultDesc
     * @return \Illuminate\Http\JsonResponse
     */
    private function formatResponse(int $resultCode, string $resultDesc): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'ResultCode' => $resultCode,
            'ResultDesc' => $resultDesc
        ]);
    }

    /**
     * Validation endpoint for M-Pesa (C2B validations)
     * Not used for STK Push but kept for future C2B implementations
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function validateTransaction(Request $request)
    {
        Log::info('M-Pesa Validation Request', $request->all());
        
        // Always accept validation requests
        return $this->formatResponse(0, 'Accepted');
    }

    /**
     * Confirmation endpoint for M-Pesa (C2B confirmations)
     * Not used for STK Push but kept for future C2B implementations
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function confirmTransaction(Request $request)
    {
        Log::info('M-Pesa Confirmation Request', $request->all());
        
        // Process confirmation if needed
        // This is where you'd handle C2B payment confirmations
        
        return $this->formatResponse(0, 'Confirmed');
    }

    /**
     * Simulate callback for testing purposes (REMOVE IN PRODUCTION)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function simulateCallback(Request $request)
    {
        if (app()->environment('production')) {
            abort(404);
        }

        $checkoutId = $request->checkout_request_id;
        $resultCode = $request->result_code ?? 0;

        $simulatedData = [
            'Body' => [
                'stkCallback' => [
                    'MerchantRequestID' => 'SIM-' . uniqid(),
                    'CheckoutRequestID' => $checkoutId,
                    'ResultCode' => $resultCode,
                    'ResultDesc' => $resultCode == 0 ? 'The service request is processed successfully.' : 'Transaction cancelled by user',
                    'CallbackMetadata' => $resultCode == 0 ? [
                        'Item' => [
                            ['Name' => 'Amount', 'Value' => $request->amount ?? 100],
                            ['Name' => 'MpesaReceiptNumber', 'Value' => 'SIM' . rand(100000, 999999)],
                            ['Name' => 'TransactionDate', 'Value' => date('YmdHis')],
                            ['Name' => 'PhoneNumber', 'Value' => $request->phone ?? '254712345678']
                        ]
                    ] : null
                ]
            ]
        ];

        $request->merge($simulatedData);
        
        return $this->handlePaymentCallback($request);
    }
}