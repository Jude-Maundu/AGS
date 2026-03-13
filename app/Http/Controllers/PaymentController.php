<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

/**
 * Payment Controller
 * 
 * Handles payment processing including M-Pesa STK Push,
 * payment verification, and manual payment recording
 */
class PaymentController extends Controller
{
    protected $paymentGateway;

    public function __construct(PaymentGatewayService $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    /**
     * Display payment form for an invoice
     */
    public function show(Invoice $invoice)
    {
        // Check if invoice belongs to authenticated user or is admin/secretary
        if (auth()->user()->role->name !== 'admin' && 
            auth()->user()->role->name !== 'secretary' && 
            $invoice->customer_id !== auth()->user()->id) {
            abort(403, 'Unauthorized action');
        }

        return view('payments.show', [
            'invoice' => $invoice,
            'mpesaConfigured' => $this->paymentGateway->isConfigured(),
            'paymentMethods' => ['mpesa', 'bank', 'cash'],
        ]);
    }

    /**
     * Initiate M-Pesa STK Push payment
     */
    public function initiateMpesa(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'phone_number' => 'required|string|min:9|max:12',
            'amount' => 'required|numeric|min:1|max:' . $invoice->balance_due,
        ]);

        try {
            // Format phone number
            $formattedPhone = $this->paymentGateway->formatPhoneNumber($validated['phone_number']);
            
            if (!$formattedPhone) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid phone number format. Please use format: 0712345678 or 254712345678',
                ], 422);
            }

            // Create pending payment record with initiated_by tracking
            $payment = Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $validated['amount'],
                'payment_method' => 'mpesa',
                'mpesa_phone' => $formattedPhone,
                'status' => 'pending',
                'initiated_by' => auth()->id(), // Track who initiated the payment
            ]);

            // Send STK Push
            $result = $this->paymentGateway->sendStkPush(
                $formattedPhone,
                $validated['amount'],
                $invoice->invoice_number,
                'Invoice Payment - ' . $invoice->invoice_number
            );

            if ($result['success']) {
                // Store checkout IDs for later verification
                $payment->update([
                    'checkout_request_id' => $result['checkout_id'] ?? null,
                    'merchant_request_id' => $result['request_id'] ?? null,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'STK Push sent! Please enter your M-Pesa PIN on your phone',
                    'payment_id' => $payment->id,
                ]);
            }

            // Log failure
            Log::error('STK Push Failed', ['result' => $result]);
            
            // Delete pending payment
            $payment->delete();

            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Failed to send STK Push',
            ], 400);
        } catch (\Exception $e) {
            Log::error('Payment Initiation Error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred. Please try again.',
            ], 500);
        }
    }

    /**
     * Check M-Pesa payment status
     */
    public function checkStatus(Request $request, Payment $payment)
    {
        // Verify ownership
        if ($payment->invoice->customer_id !== auth()->user()->id && 
            auth()->user()->role->name !== 'admin' && 
            auth()->user()->role->name !== 'secretary') {
            abort(403, 'Unauthorized');
        }

        if ($payment->status !== 'pending') {
            return response()->json([
                'success' => $payment->status === 'completed',
                'status' => $payment->status,
                'message' => $payment->status === 'completed' ? 'Payment successful' : 'Payment ' . $payment->status,
            ]);
        }

        if (!$payment->checkout_request_id) {
            return response()->json([
                'success' => false,
                'status' => 'pending',
                'message' => 'Payment still pending',
            ]);
        }

        // Query M-Pesa
        $result = $this->paymentGateway->queryPaymentStatus($payment->checkout_request_id);

        if ($result['success'] && $result['status'] === 'completed') {
            $payment->update(['status' => 'completed', 'paid_at' => now()]);
            
            // Update invoice
            $this->updateInvoiceStatus($payment->invoice);

            return response()->json([
                'success' => true,
                'status' => 'completed',
                'message' => 'Payment successful!',
            ]);
        }

        return response()->json([
            'success' => false,
            'status' => $result['status'] ?? 'pending',
            'message' => $result['message'] ?? 'Payment still processing',
        ]);
    }

    /**
     * Record manual payment (bank, cash, check)
     */
    public function recordManualPayment(Request $request, Invoice $invoice)
    {
        // Only admin and secretary can record manual payments
        if (auth()->user()->role->name !== 'admin' && auth()->user()->role->name !== 'secretary') {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1|max:' . $invoice->balance_due,
            'payment_method' => 'required|in:bank,cash,check',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // Create payment record
            $payment = Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'reference' => $validated['reference'],
                'notes' => $validated['notes'],
                'status' => 'completed',
                'paid_at' => now(),
                'recorded_by' => auth()->id(),
            ]);

            // Update invoice
            $this->updateInvoiceStatus($invoice);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment recorded successfully',
                'payment' => $payment,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Manual Payment Recording Error', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to record payment',
            ], 500);
        }
    }

    /**
     * M-Pesa callback endpoint
     */
    public function mpesaCallback(Request $request)
    {
        try {
            $callbackData = $request->all();

            Log::info('M-Pesa Callback Data', ['data' => $callbackData]);

            // Process callback
            $success = $this->paymentGateway->processCallback($callbackData);

            // Always return 200 to M-Pesa
            return response()->json(['success' => $success], 200);
        } catch (\Exception $e) {
            Log::error('Callback Processing Exception', ['error' => $e->getMessage()]);
            return response()->json(['success' => false], 200);
        }
    }

    /**
     * Display payment history for an invoice
     */
    public function paymentHistory(Invoice $invoice)
    {
        // Check authorization
        if ($invoice->customer_id !== auth()->user()->id && 
            auth()->user()->role->name !== 'admin' && 
            auth()->user()->role->name !== 'secretary') {
            abort(403, 'Unauthorized');
        }

        $payments = Payment::where('invoice_id', $invoice->id)
            ->where('status', 'completed')
            ->orderBy('paid_at', 'desc')
            ->get();

        return view('payments.history', [
            'invoice' => $invoice,
            'payments' => $payments,
        ]);
    }

    /**
     * Initiate refund/reversal
     */
    public function initiateRefund(Request $request, Payment $payment)
    {
        // Only admin can initiate refunds
        if (auth()->user()->role->name !== 'admin') {
            abort(403, 'Unauthorized');
        }

        if ($payment->status !== 'completed' || $payment->payment_method !== 'mpesa') {
            return response()->json([
                'success' => false,
                'message' => 'Only completed M-Pesa payments can be refunded',
            ], 400);
        }

        try {
            // Initiate B2C payment (refund)
            $result = $this->paymentGateway->sendB2CPayment(
                $payment->mpesa_phone,
                $payment->amount,
                'Refund for Invoice #' . $payment->invoice->invoice_number
            );

            if ($result['success']) {
                // Create refund payment record
                $refund = Payment::create([
                    'invoice_id' => $payment->invoice_id,
                    'amount' => -$payment->amount,
                    'payment_method' => 'mpesa_refund',
                    'reference' => $payment->reference,
                    'mpesa_phone' => $payment->mpesa_phone,
                    'status' => 'completed',
                    'paid_at' => now(),
                    'notes' => 'Refund initiated',
                ]);

                // Update invoice balance
                $this->updateInvoiceStatus($payment->invoice);

                return response()->json([
                    'success' => true,
                    'message' => 'Refund initiated successfully',
                    'refund' => $refund,
                ]);
            }

            Log::error('Refund Failed', ['result' => $result]);
            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Refund failed',
            ], 400);
        } catch (\Exception $e) {
            Log::error('Refund Error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred',
            ], 500);
        }
    }

    /**
     * Helper: Update invoice status based on payments
     */
    private function updateInvoiceStatus(Invoice $invoice)
    {
        $totalPaid = Payment::where('invoice_id', $invoice->id)
            ->where('status', 'completed')
            ->sum('amount');

        $balanceDue = $invoice->total_amount - $totalPaid;

        if ($balanceDue <= 0) {
            $invoice->update([
                'status' => 'paid',
                'balance_due' => 0,
            ]);
        } else {
            $invoice->update([
                'status' => 'partial',
                'balance_due' => $balanceDue,
            ]);
        }
    }

    /**
     * Generate payment receipt
     */
    public function receipt(Payment $payment)
    {
        // Check authorization
        if ($payment->invoice->customer_id !== auth()->user()->id && 
            auth()->user()->role->name !== 'admin' && 
            auth()->user()->role->name !== 'secretary') {
            abort(403, 'Unauthorized');
        }

        return view('payments.receipt', [
            'payment' => $payment,
            'invoice' => $payment->invoice,
        ]);
    }

    /**
     * Send payment reminder to customer
     */
    public function sendReminder(Request $request, Invoice $invoice)
    {
        // Only admin, secretary, and service advisors can send reminders
        $allowedRoles = ['admin', 'manager', 'secretary', 'service_advisor', 'cashier'];
        if (!auth()->user()->role || !in_array(auth()->user()->role->name, $allowedRoles)) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'notification_type' => 'required|in:sms,email,both',
            'custom_message' => 'nullable|string|max:500',
        ]);

        try {
            // Create payment reminder
            $reminder = \App\Models\PaymentReminder::create([
                'invoice_id' => $invoice->id,
                'customer_id' => $invoice->customer_id,
                'sent_by' => auth()->id(),
                'notification_type' => $validated['notification_type'],
                'phone' => $invoice->customer->phone,
                'email' => $invoice->customer->email,
                'message' => $validated['custom_message'],
                'sent_at' => now(),
            ]);

            // Send the reminder
            $sent = \App\Services\NotificationService::sendPaymentReminder($reminder);

            if ($sent) {
                return response()->json([
                    'success' => true,
                    'message' => 'Payment reminder sent successfully',
                    'reminder_id' => $reminder->id,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to send reminder. Please try again.',
            ], 400);
        } catch (\Exception $e) {
            Log::error('Reminder Send Error', [
                'invoice_id' => $invoice->id,
                'error' => $e->getMessage(),
                'sent_by' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * View payment reminders for an invoice
     */
    public function reminders(Invoice $invoice)
    {
        // Check authorization
        $allowedRoles = ['admin', 'manager', 'secretary', 'service_advisor', 'cashier'];
        if (!auth()->user()->role || !in_array(auth()->user()->role->name, $allowedRoles)) {
            abort(403, 'Unauthorized');
        }

        $reminders = \App\Models\PaymentReminder::where('invoice_id', $invoice->id)
            ->latest()
            ->paginate(15);

        return view('payments.reminders', [
            'invoice' => $invoice,
            'reminders' => $reminders,
        ]);
    }

    /**
     * Send bulk payment reminders
     */
    public function sendBulkReminders(Request $request)
    {
        // Only admin and secretary
        $allowedRoles = ['admin', 'manager', 'secretary'];
        if (!auth()->user()->role || !in_array(auth()->user()->role->name, $allowedRoles)) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'invoice_ids' => 'required|array|min:1',
            'invoice_ids.*' => 'exists:invoices,id',
            'notification_type' => 'required|in:sms,email,both',
            'custom_message' => 'nullable|string|max:500',
            'filter_status' => 'nullable|in:overdue,partial',
        ]);

        try {
            $invoiceIds = $validated['invoice_ids'];

            // Filter by status if specified
            if ($validated['filter_status'] === 'overdue') {
                $invoiceIds = \App\Models\Invoice::whereIn('id', $invoiceIds)
                    ->where('status', 'overdue')
                    ->pluck('id')
                    ->toArray();
            } elseif ($validated['filter_status'] === 'partial') {
                $invoiceIds = \App\Models\Invoice::whereIn('id', $invoiceIds)
                    ->where('status', 'partial')
                    ->pluck('id')
                    ->toArray();
            }

            $results = \App\Services\NotificationService::sendBulkReminders(
                $invoiceIds,
                $validated['notification_type'],
                auth()->id()
            );

            Log::info('Bulk Reminders Sent', [
                'count' => count($invoiceIds),
                'sent_by' => auth()->user()->name,
                'email' => auth()->user()->email,
            ]);

            return response()->json([
                'success' => true,
                'message' => "Reminders sent: {$results['success']} successful, {$results['failed']} failed",
                'data' => $results,
            ]);
        } catch (\Exception $e) {
            Log::error('Bulk Reminder Error', [
                'error' => $e->getMessage(),
                'sent_by' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }
}
