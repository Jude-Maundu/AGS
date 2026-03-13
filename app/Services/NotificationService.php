<?php

namespace App\Services;

use App\Models\PaymentReminder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

/**
 * Notification Service
 * 
 * Handles sending SMS and email notifications for payment reminders
 */
class NotificationService
{
    /**
     * Send payment reminder notification
     */
    public static function sendPaymentReminder(
        PaymentReminder $reminder,
        array $options = []
    ): bool {
        try {
            $sent = false;

            // Send SMS if included
            if (in_array($reminder->notification_type, ['sms', 'both'])) {
                $smsSent = self::sendSMS(
                    $reminder->phone,
                    $reminder->message ?? self::generateSMSMessage($reminder),
                    $reminder
                );
                $sent = $sent || $smsSent;
            }

            // Send Email if included
            if (in_array($reminder->notification_type, ['email', 'both'])) {
                $emailSent = self::sendEmail(
                    $reminder->email,
                    $reminder,
                    $options
                );
                $sent = $sent || $emailSent;
            }

            if ($sent) {
                $reminder->markAsSent();
            }

            return $sent;
        } catch (\Exception $e) {
            Log::error('Payment Reminder Send Error', [
                'reminder_id' => $reminder->id,
                'error' => $e->getMessage(),
            ]);
            $reminder->markAsFailed($e->getMessage());
            return false;
        }
    }

    /**
     * Send SMS notification
     */
    public static function sendSMS(string $phone, string $message, PaymentReminder $reminder): bool
    {
        try {
            // Check if SMS is configured
            if (!self::isSMSConfigured()) {
                Log::warning('SMS not configured', ['phone' => $phone]);
                return false;
            }

            // Format phone number
            $formattedPhone = PaymentGatewayService::formatPhoneNumber($phone);
            if (!$formattedPhone) {
                throw new \Exception('Invalid phone number format');
            }

            // Send SMS via Afro API or similar provider
            $response = Http::withToken(env('SMS_API_TOKEN', ''))
                ->post(env('SMS_API_URL', 'https://api.sms.co.ke/send'), [
                    'phone' => $formattedPhone,
                    'message' => $message,
                    'sender_id' => env('SMS_SENDER_ID', 'AGS'),
                ]);

            if ($response->successful()) {
                Log::info('SMS Sent Successfully', [
                    'phone' => $formattedPhone,
                    'reminder_id' => $reminder->id,
                ]);
                return true;
            }

            Log::error('SMS Send Failed', [
                'phone' => $formattedPhone,
                'response' => $response->body(),
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error('SMS Exception', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Send Email notification
     */
    public static function sendEmail(string $email, PaymentReminder $reminder, array $options = []): bool
    {
        try {
            $invoice = $reminder->invoice;
            $customer = $reminder->customer;

            $mailData = [
                'customer_name' => $customer->name,
                'invoice_number' => $invoice->invoice_number,
                'balance_due' => $invoice->balance_due,
                'due_date' => $invoice->due_date,
                'payment_url' => route('payment.show', $invoice),
                'message' => $reminder->message,
                'business_name' => env('APP_NAME', 'AGS Garage'),
                'business_phone' => env('APP_PHONE', '+254701234567'),
                'business_email' => env('MAIL_FROM_ADDRESS', 'info@agsgarage.ke'),
            ];

            // Send email
            Mail::send('emails.payment-reminder', $mailData, function ($message) use ($email, $invoice) {
                $message->to($email)
                    ->subject('Payment Reminder - Invoice #' . $invoice->invoice_number);
            });

            Log::info('Email Sent Successfully', [
                'email' => $email,
                'reminder_id' => $reminder->id,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Email Send Exception', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Generate SMS message
     */
    public static function generateSMSMessage(PaymentReminder $reminder): string
    {
        $invoice = $reminder->invoice;
        $balance = number_format($invoice->balance_due, 0);

        return sprintf(
            "Hi %s, Please pay Ksh %s for Invoice #%s. Due: %s. Pay now: %s",
            $reminder->customer->name,
            $balance,
            $invoice->invoice_number,
            $invoice->due_date->format('M d'),
            route('payment.show', $invoice)
        );
    }

    /**
     * Check if SMS is configured
     */
    public static function isSMSConfigured(): bool
    {
        return !empty(env('SMS_API_TOKEN')) && !empty(env('SMS_API_URL'));
    }

    /**
     * Retry failed reminders
     */
    public static function retryFailedReminders(int $hoursInterval = 24): int
    {
        $reminders = PaymentReminder::where('status', 'failed')
            ->where(function ($query) use ($hoursInterval) {
                $query->whereNull('last_retry_at')
                    ->orWhere('last_retry_at', '<', now()->subHours($hoursInterval));
            })
            ->where('retry_count', '<', 3) // Max 3 retries
            ->get();

        $retried = 0;

        foreach ($reminders as $reminder) {
            if (self::sendPaymentReminder($reminder)) {
                $reminder->update([
                    'retry_count' => $reminder->retry_count + 1,
                    'last_retry_at' => now(),
                ]);
                $retried++;
            }
        }

        Log::info('Payment Reminders Retried', ['count' => $retried]);
        return $retried;
    }

    /**
     * Send bulk payment reminders
     */
    public static function sendBulkReminders(array $invoiceIds, string $notificationType = 'both', string $userId = null): array
    {
        $results = [
            'success' => 0,
            'failed' => 0,
            'reminders' => [],
        ];

        foreach ($invoiceIds as $invoiceId) {
            try {
                $reminder = PaymentReminder::create([
                    'invoice_id' => $invoiceId,
                    'customer_id' => \App\Models\Invoice::find($invoiceId)->customer_id,
                    'sent_by' => $userId ?? auth()->id(),
                    'notification_type' => $notificationType,
                    'phone' => \App\Models\Invoice::find($invoiceId)->customer->phone,
                    'email' => \App\Models\Invoice::find($invoiceId)->customer->email,
                    'sent_at' => now(),
                ]);

                if (self::sendPaymentReminder($reminder)) {
                    $results['success']++;
                } else {
                    $results['failed']++;
                }

                $results['reminders'][] = $reminder->id;
            } catch (\Exception $e) {
                $results['failed']++;
                Log::error('Bulk Reminder Error', ['invoice_id' => $invoiceId, 'error' => $e->getMessage()]);
            }
        }

        return $results;
    }

    /**
     * Get reminder statistics
     */
    public static function getReminderStats(int $days = 30): array
    {
        $startDate = now()->subDays($days);

        return [
            'total_sent' => PaymentReminder::where('sent_at', '>=', $startDate)->count(),
            'total_read' => PaymentReminder::whereNotNull('read_at')->where('sent_at', '>=', $startDate)->count(),
            'success_rate' => self::getSuccessRate($startDate),
            'by_type' => [
                'sms' => PaymentReminder::where('notification_type', 'sms')->where('sent_at', '>=', $startDate)->count(),
                'email' => PaymentReminder::where('notification_type', 'email')->where('sent_at', '>=', $startDate)->count(),
                'both' => PaymentReminder::where('notification_type', 'both')->where('sent_at', '>=', $startDate)->count(),
            ],
            'by_status' => [
                'sent' => PaymentReminder::where('status', 'sent')->where('sent_at', '>=', $startDate)->count(),
                'failed' => PaymentReminder::where('status', 'failed')->where('sent_at', '>=', $startDate)->count(),
                'read' => PaymentReminder::whereNotNull('read_at')->where('sent_at', '>=', $startDate)->count(),
            ],
        ];
    }

    /**
     * Calculate success rate
     */
    private static function getSuccessRate(\DateTime $startDate): float
    {
        $total = PaymentReminder::where('sent_at', '>=', $startDate)->count();
        if ($total === 0) return 0;

        $successful = PaymentReminder::where('status', 'sent')
            ->where('sent_at', '>=', $startDate)
            ->count();

        return round(($successful / $total) * 100, 2);
    }
}
