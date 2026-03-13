<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function index(): View
    {
        $payments = Payment::with('invoice', 'customer')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('admin.payments.index', compact('payments'));
    }

    public function create(Request $request): View
    {
        $invoices = Invoice::where('status', '!=', 'paid')->with(['customer', 'customer.user'])->get();
        $selectedInvoiceId = $request->query('invoice_id');
        $selectedInvoice = null;
        
        if ($selectedInvoiceId) {
            $selectedInvoice = Invoice::with(['customer', 'customer.user'])->find($selectedInvoiceId);
        }
        
        return view('admin.payments.create', compact('invoices', 'selectedInvoice', 'selectedInvoiceId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,card,bank_transfer,mpesa,cheque',
            'transaction_id' => 'nullable|string|max:100',
            'reference' => 'nullable|string|max:100',
            'paid_at' => 'required|date',
            'mpesa_code' => 'nullable|string|max:50',
            'mpesa_phone' => 'nullable|string|max:20',
            'card_last_four' => 'nullable|string|max:4',
            'bank_name' => 'nullable|string|max:100',
            'cheque_number' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $invoice = Invoice::findOrFail($validated['invoice_id']);
        $validated['customer_id'] = $invoice->customer_id;
        $validated['status'] = 'completed';
        $validated['recorded_by'] = auth()->id();
        
        // Map form fields to database columns
        $validated['payment_date'] = $validated['paid_at'];
        unset($validated['paid_at']);
        
        // Map form reference to reference_number (for general payments)
        $validated['reference_number'] = $validated['reference'] ?? null;
        unset($validated['reference']);
        
        // Map mpesa_code from form to reference column (for M-Pesa payments)
        if (isset($validated['mpesa_code']) && $validated['mpesa_code']) {
            $validated['reference'] = $validated['mpesa_code'];
        }
        unset($validated['mpesa_code']);
        
        // Remove fields that don't exist in database
        unset($validated['mpesa_phone']);
        
        // Clean up payment method-specific fields that are empty
        // Only keep fields relevant to the selected payment method
        $paymentMethod = $validated['payment_method'];
        
        if ($paymentMethod !== 'card') {
            unset($validated['card_last_four']);
        }
        
        if ($paymentMethod !== 'cheque' && $paymentMethod !== 'bank_transfer') {
            unset($validated['bank_name']);
            unset($validated['cheque_number']);
        }

        Payment::create($validated);

        // Update invoice's paid_amount, balance_due, and status
        $invoice->updatePaymentStatus();

        return redirect()->route('admin.payments.index')->with('success', 'Payment recorded successfully. Invoice #' . $invoice->invoice_number . ' has been updated.');
    }

    public function show(Payment $payment): View
    {
        $payment->load('invoice', 'customer');
        return view('admin.payments.show', compact('payment'));
    }

    public function edit(Payment $payment): View
    {
        $invoices = Invoice::get();
        return view('admin.payments.edit', compact('payment', 'invoices'));
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,card,bank_transfer,mpesa,cheque',
            'transaction_id' => 'nullable|string|max:100',
            'reference' => 'nullable|string|max:100',
            'paid_at' => 'required|date',
            'mpesa_code' => 'nullable|string|max:50',
            'mpesa_phone' => 'nullable|string|max:20',
            'card_last_four' => 'nullable|string|max:4',
            'bank_name' => 'nullable|string|max:100',
            'cheque_number' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $oldAmount = $payment->amount;
        $oldInvoiceId = $payment->invoice_id;

        // Map form fields to database columns
        $validated['payment_date'] = $validated['paid_at'];
        unset($validated['paid_at']);
        
        // Map form reference to reference_number (for general payments)
        $validated['reference_number'] = $validated['reference'] ?? null;
        unset($validated['reference']);
        
        // Map mpesa_code from form to reference column (for M-Pesa payments)
        if (isset($validated['mpesa_code']) && $validated['mpesa_code']) {
            $validated['reference'] = $validated['mpesa_code'];
        }
        unset($validated['mpesa_code']);
        
        // Remove fields that don't exist in database
        unset($validated['mpesa_phone']);
        
        // Clean up payment method-specific fields that are empty
        // Only keep fields relevant to the selected payment method
        $paymentMethod = $validated['payment_method'];
        
        if ($paymentMethod !== 'card') {
            unset($validated['card_last_four']);
        }
        
        if ($paymentMethod !== 'cheque' && $paymentMethod !== 'bank_transfer') {
            unset($validated['bank_name']);
            unset($validated['cheque_number']);
        }

        $payment->update($validated);

        // Update invoice statuses for both old and new invoices
        if ($oldInvoiceId !== $validated['invoice_id']) {
            $oldInvoice = Invoice::findOrFail($oldInvoiceId);
            $oldTotalPaid = $oldInvoice->payments()->sum('amount');
            if ($oldTotalPaid <= 0) {
                $oldInvoice->update(['status' => 'issued']);
            } elseif ($oldTotalPaid < $oldInvoice->total) {
                $oldInvoice->update(['status' => 'partial']);
            }
        }

        $invoice = Invoice::findOrFail($validated['invoice_id']);
        $totalPaid = $invoice->payments()->sum('amount');
        if ($totalPaid >= $invoice->total) {
            $invoice->update(['status' => 'paid']);
        } elseif ($totalPaid > 0) {
            $invoice->update(['status' => 'partial']);
        } else {
            $invoice->update(['status' => 'issued']);
        }

        return redirect()->route('admin.payments.index')->with('success', 'Payment updated successfully');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $invoice = $payment->invoice;
        $payment->delete();

        // Update invoice status
        $totalPaid = $invoice->payments()->sum('amount');
        if ($totalPaid <= 0) {
            $invoice->update(['status' => 'issued']);
        } elseif ($totalPaid < $invoice->total) {
            $invoice->update(['status' => 'partial']);
        }

        return redirect()->route('admin.payments.index')->with('success', 'Payment deleted successfully');
    }

    /**
     * Download payment receipt as PDF
     */
    public function downloadReceipt(Payment $payment)
    {
        // Return the receipt view which can be printed/exported to PDF by browser
        return view('admin.payments.receipt', compact('payment'));
    }

    /**
     * Send M-Pesa STK Push from AJAX
     */
    public function sendStkPush(Request $request)
    {
        // Log incoming request for debugging
        Log::info('STK Push Request', [
            'user_id' => auth()->id(),
            'invoice_id' => $request->invoice_id,
            'amount' => $request->amount,
            'phone' => $request->phone_number,
        ]);

        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'phone_number' => 'required|string|min:9|max:12',
        ]);

        try {
            $invoice = Invoice::findOrFail($validated['invoice_id']);
            
            // Normalize phone number to Safaricom format (254xxxxxxxxx)
            $phone = $validated['phone_number'];
            if (str_starts_with($phone, '+')) {
                $phone = substr($phone, 1);
            } elseif (str_starts_with($phone, '0')) {
                $phone = '254' . substr($phone, 1);
            } elseif (!str_starts_with($phone, '254')) {
                $phone = '254' . $phone;
            }

            // Send STK Push via M-Pesa service
            $mpesaService = app(\App\Services\MpesaService::class);
            $result = $mpesaService->stkPush(
                $phone,
                $validated['amount'],
                $invoice->invoice_number,
                'Payment for Invoice ' . $invoice->invoice_number
            );

            if ($result['success']) {
                // Store M-Pesa transaction record
                \App\Models\MpesaTransaction::create([
                    'invoice_id' => $validated['invoice_id'],
                    'user_id' => auth()->id(),
                    'phone_number' => $phone,
                    'amount' => $validated['amount'],
                    'checkout_request_id' => $result['checkout_request_id'],
                    'request_id' => $result['merchant_request_id'] ?? null,
                    'status' => 'pending',
                    'expires_at' => now()->addMinutes(5),
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'STK Push sent successfully',
                    'checkout_id' => $result['checkout_request_id'],
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Failed to send STK Push',
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check M-Pesa STK Push status
     */
    public function checkStkStatus(Request $request, $checkoutId)
    {
        try {
            // Find the M-Pesa transaction
            $mpesaTx = \App\Models\MpesaTransaction::where('checkout_request_id', $checkoutId)->firstOrFail();

            // If already completed, return immediately
            if ($mpesaTx->status === 'completed') {
                return response()->json([
                    'success' => true,
                    'status' => 'completed',
                    'mpesa_code' => $mpesaTx->mpesa_code,
                    'message' => 'Payment completed successfully',
                ]);
            }

            // If expired, mark as failed
            if ($mpesaTx->hasExpired()) {
                $mpesaTx->markAsFailed('STK Push expired', 1001);
                return response()->json([
                    'success' => false,
                    'status' => 'expired',
                    'message' => 'STK Push request expired',
                ]);
            }

            // Query M-Pesa for latest status
            $gateway = app(\App\Services\PaymentGatewayService::class);
            $result = $gateway->queryPaymentStatus($checkoutId);

            if ($result['success'] && ($result['status'] === 'completed' || $result['status'] === 'failed')) {
                if ($result['status'] === 'completed') {
                    $mpesaTx->markAsCompleted($result['mpesa_code'] ?? '', $result);
                    return response()->json([
                        'success' => true,
                        'status' => 'completed',
                        'mpesa_code' => $result['mpesa_code'] ?? '',
                        'message' => 'Payment completed successfully',
                    ]);
                } else {
                    $mpesaTx->markAsFailed($result['message'] ?? 'Payment failed', $result['result_code'] ?? null, $result);
                    return response()->json([
                        'success' => false,
                        'status' => 'failed',
                        'message' => $result['message'] ?? 'Payment failed',
                    ]);
                }
            }

            // Still pending
            return response()->json([
                'success' => true,
                'status' => 'pending',
                'message' => 'Waiting for user to complete payment',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: Send M-Pesa STK Push (no session auth, uses API key)
     */
    public function sendStkPushApi(Request $request)
    {
        // Validate API key
        $apiKey = $request->header('X-API-Key');
        $validKey = config('mpesa.stk_api_key');
        
        if (!$apiKey || $apiKey !== $validKey) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid API key'
            ], 401);
        }

        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'phone_number' => 'required|string|min:9|max:12',
        ]);

        try {
            $invoice = Invoice::findOrFail($validated['invoice_id']);
            
            // Normalize phone number
            $phone = $validated['phone_number'];
            if (str_starts_with($phone, '+')) {
                $phone = substr($phone, 1);
            } elseif (str_starts_with($phone, '0')) {
                $phone = '254' . substr($phone, 1);
            } elseif (!str_starts_with($phone, '254')) {
                $phone = '254' . $phone;
            }

            $mpesaService = app(\App\Services\MpesaService::class);
            $result = $mpesaService->stkPush(
                $phone,
                $validated['amount'],
                $invoice->invoice_number,
                'Payment for Invoice ' . $invoice->invoice_number
            );

            if ($result['success']) {
                \App\Models\MpesaTransaction::create([
                    'invoice_id' => $validated['invoice_id'],
                    'user_id' => null,
                    'phone_number' => $phone,
                    'amount' => $validated['amount'],
                    'checkout_request_id' => $result['checkout_request_id'],
                    'request_id' => $result['merchant_request_id'] ?? null,
                    'status' => 'pending',
                    'expires_at' => now()->addMinutes(5),
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'STK Push sent successfully',
                    'checkout_id' => $result['checkout_request_id'],
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Failed to send STK Push',
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: Check M-Pesa STK Push status
     */
    public function checkStkStatusApi(Request $request, $checkoutId)
    {
        // Validate API key
        $apiKey = $request->header('X-API-Key');
        $validKey = config('mpesa.stk_api_key');
        
        if (!$apiKey || $apiKey !== $validKey) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid API key'
            ], 401);
        }

        try {
            $mpesaTx = \App\Models\MpesaTransaction::where('checkout_request_id', $checkoutId)->firstOrFail();

            // If already marked as completed, return immediately
            if ($mpesaTx->status === 'completed') {
                return response()->json([
                    'success' => true,
                    'status' => 'completed',
                    'mpesa_code' => $mpesaTx->mpesa_code,
                    'message' => 'Payment completed successfully',
                ]);
            }

            // If already marked as failed, return immediately
            if ($mpesaTx->status === 'failed') {
                return response()->json([
                    'success' => false,
                    'status' => 'failed',
                    'message' => $mpesaTx->failure_reason ?? 'Payment failed',
                ]);
            }

            // Check if expired
            if ($mpesaTx->hasExpired()) {
                $mpesaTx->markAsFailed('STK Push expired', 1001);
                return response()->json([
                    'success' => false,
                    'status' => 'expired',
                    'message' => 'STK Push request expired',
                ]);
            }

            // Still pending - query M-Pesa for the latest status
            $gateway = app(\App\Services\PaymentGatewayService::class);
            $result = $gateway->queryPaymentStatus($checkoutId);

            if ($result['success'] && ($result['status'] === 'completed' || $result['status'] === 'failed')) {
                if ($result['status'] === 'completed') {
                    $mpesaTx->markAsCompleted($result['mpesa_code'] ?? '', $result);
                    
                    // Create payment record only if we have a valid mpesa_code
                    $mpesaCode = $result['mpesa_code'] ?? '';
                    if (!empty($mpesaCode) && $mpesaCode !== 'N/A') {
                        $existingPayment = \App\Models\Payment::where('invoice_id', $mpesaTx->invoice_id)
                            ->where('amount', $mpesaTx->amount)
                            ->where('payment_method', 'mpesa')
                            ->where('reference', $mpesaCode)
                            ->first();
                        
                        if (!$existingPayment) {
                            $payment = \App\Models\Payment::create([
                                'invoice_id' => $mpesaTx->invoice_id,
                                'customer_id' => $mpesaTx->invoice->customer_id,
                                'amount' => $mpesaTx->amount,
                                'payment_method' => 'mpesa',
                                'payment_date' => now(),
                                'reference' => $mpesaCode,
                                'transaction_id' => $mpesaCode,
                                'reference_number' => $checkoutId,
                                'status' => 'completed',
                                'recorded_by' => $mpesaTx->user_id ?? auth()->id(),
                                'notes' => "M-Pesa payment completed via polling. Receipt: " . $mpesaCode
                            ]);
                            
                            // Update invoice status
                            $mpesaTx->invoice->updatePaymentStatus();
                            
                            \Illuminate\Support\Facades\Log::info('Payment recorded via polling', [
                                'payment_id' => $payment->id,
                                'mpesa_code' => $mpesaCode,
                                'invoice_id' => $mpesaTx->invoice_id
                            ]);
                            
                            $paymentRecorded = true;
                        } else {
                            $paymentRecorded = true; // Payment already exists
                        }
                    } else {
                        // No valid mpesa_code yet, transaction marked as completed but payment not created
                        $paymentRecorded = false;
                    }
                    
                    return response()->json([
                        'success' => true,
                        'status' => 'completed',
                        'mpesa_code' => $mpesaCode,
                        'message' => 'Payment completed successfully',
                        'payment_recorded' => $paymentRecorded,
                    ]);
                } else {
                    $mpesaTx->markAsFailed($result['message'] ?? 'Payment failed', $result['result_code'] ?? null, $result);
                    return response()->json([
                        'success' => false,
                        'status' => 'failed',
                        'message' => $result['message'] ?? 'Payment failed',
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'status' => 'pending',
                'message' => 'Waiting for user to complete payment',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get invoice details with customer info for form auto-fill
     */
    public function getInvoiceDetails(Request $request, $invoiceId)
    {
        try {
            $invoice = Invoice::with(['customer', 'customer.user'])
                ->findOrFail($invoiceId);

            $customer = $invoice->customer;
            $user = $customer->user ?? null;
            
            // Try to get phone from either customer or user
            $phone = $customer->phone ?? $user->phone ?? '';

            return response()->json([
                'success' => true,
                'invoice' => [
                    'id' => $invoice->id,
                    'invoice_number' => $invoice->invoice_number,
                    'total_amount' => $invoice->total_amount,
                    'paid_amount' => $invoice->paid_amount,
                    'balance_due' => $invoice->balance_due,
                    'status' => $invoice->status,
                ],
                'customer' => [
                    'name' => $user->name ?? 'N/A',
                    'email' => $user->email ?? 'N/A',
                    'phone' => $phone,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching invoice details', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Invoice not found',
            ], 404);
        }
    }
}
