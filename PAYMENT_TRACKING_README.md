# Payment Tracking & Reminder System Documentation

## Overview

The AGS payment system now includes comprehensive payment tracking and automated reminder functionality. This allows secretaries and admins to:

1. **Track who initiates payments** - Record which user sent each payment prompt
2. **Send payment reminders** - Notify customers via SMS, email, or both
3. **Manage reminders** - View history, resend failed reminders, track read status
4. **Bulk operations** - Send reminders to multiple customers at once
5. **Audit trail** - Complete logging of all reminder activities

## Features

### 1. Payment Initiator Tracking

Every payment includes tracking of who initiated it:

```
Payment Fields:
- initiated_by: User ID of who sent the payment prompt
- paid_at: When the payment was actually completed
- recorded_by: Who recorded manual payments
- status: pending, completed, failed
```

**Use Case:** Track which secretary collected which payment for accountability and performance metrics.

### 2. Payment Reminders

**Send Reminders via:**
- SMS to customer phone
- Email to customer email
- Both SMS and Email

**Features:**
- Custom message support (optional)
- Automatic default message generation
- Duplicate prevention
- Retry mechanism for failed sends
- Read-status tracking

### 3. Reminder Management

**Views:**
- Send reminder form on invoice payment page
- Reminders list with history
- Bulk reminder sender
- Reminder logs

**Filters:**
- By status (pending, confirmed, cancelled)
- By notification type (SMS, email, both)
- By date range

### 4. Bulk Reminders

Send reminders to multiple invoices:
- Filter by status (overdue, partial, draft)
- Custom message for all
- Track success/failure rates
- View bulk operation results

## Database Schema

### payments table (Updated)

```sql
ALTER TABLE payments ADD COLUMN initiated_by BIGINT UNSIGNED NULL;
ALTER TABLE payments ADD FOREIGN KEY (initiated_by) REFERENCES users(id);
```

### payment_reminders table (New)

```sql
CREATE TABLE payment_reminders (
    id BIGINT PRIMARY KEY,
    invoice_id BIGINT FOREIGN KEY,
    customer_id BIGINT FOREIGN KEY,
    sent_by BIGINT FOREIGN KEY,
    notification_type VARCHAR(20), -- sms, email, both
    status VARCHAR(20),            -- sent, failed, read
    phone VARCHAR(20),
    email VARCHAR(255),
    message TEXT,
    sent_at TIMESTAMP,
    read_at TIMESTAMP,
    failure_reason VARCHAR(500),
    retry_count INT,
    last_retry_at TIMESTAMP,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### payment_reminder_logs table (New)

```sql
CREATE TABLE payment_reminder_logs (
    id BIGINT PRIMARY KEY,
    payment_reminder_id BIGINT FOREIGN KEY,
    action VARCHAR(50),    -- sent, failed, read, clicked
    details VARCHAR(255),
    created_at TIMESTAMP
);
```

## Models

### PaymentReminder Model

```php
$reminder = PaymentReminder::create([
    'invoice_id' => $invoiceId,
    'customer_id' => $customerId,
    'sent_by' => auth()->id(),
    'notification_type' => 'both',
    'phone' => $phone,
    'email' => $email,
    'message' => $customMessage,
    'sent_at' => now(),
]);

// Relationships
$reminder->invoice;
$reminder->customer;
$reminder->sentBy; // User who sent
$reminder->logs;   // Reminder activity logs
```

### PaymentReminderLog Model

```php
$log = PaymentReminderLog::create([
    'payment_reminder_id' => $reminderId,
    'action' => 'sent|failed|read|clicked',
    'details' => 'Details about the action',
]);
```

## Services

### NotificationService

Handles sending reminders and managing notification delivery:

```php
// Send single reminder
NotificationService::sendPaymentReminder($reminder);

// Send bulk reminders
$results = NotificationService::sendBulkReminders(
    $invoiceIds,
    'both', // notification type
    $userId
);

// Retry failed reminders
NotificationService::retryFailedReminders(24); // 24-hour interval

// Get statistics
$stats = NotificationService::getReminderStats(30); // Last 30 days

// Send SMS
NotificationService::sendSMS($phone, $message, $reminder);

// Send Email
NotificationService::sendEmail($email, $reminder, $options);
```

## API Endpoints

### Send Single Reminder

```
POST /payments/invoice/{invoice}/send-reminder
Content-Type: application/json

{
    "notification_type": "both",
    "custom_message": "Optional message"
}

Response:
{
    "success": true,
    "message": "Payment reminder sent successfully",
    "reminder_id": 1
}
```

### View Reminders

```
GET /payments/{invoice}/reminders

Response: Reminders history list page
```

### Send Bulk Reminders

```
POST /payments/bulk-reminders
Content-Type: application/json

{
    "invoice_ids": [1, 2, 3, 4],
    "notification_type": "both",
    "custom_message": "Please settle your invoice",
    "filter_status": "overdue" // optional
}

Response:
{
    "success": true,
    "message": "Reminders sent: 4 successful, 0 failed",
    "data": {
        "success": 4,
        "failed": 0,
        "reminders": [1, 2, 3, 4]
    }
}
```

## Usage Guide

### For Secretary/Admin

#### 1. Send Single Reminder

```
1. Go to Invoice → Payment
2. Click "Payment Reminders" link
3. Fill in:
   - Notification Type (SMS/Email/Both)
   - Custom Message (Optional)
4. Click "Send Reminder"
```

#### 2. View Reminder History

```
Same page as above, shows:
- Who sent reminder (by name)
- When it was sent
- Type of notification
- Delivery status
- Whether customer read it
```

#### 3. Send Bulk Reminders

```
1. Go to Invoices list
2. Select multiple invoices
3. Click "Send Reminders"
4. Choose:
   - Notification Type
   - Custom Message
   - Filter by Status (overdue/partial)
5. Confirm and send
```

### Permission Levels

| Action | Admin | Manager | Secretary | Service Advisor | Cashier | Mechanic |
|--------|-------|---------|-----------|-----------------|---------|----------|
| Send Reminder | ✓ | ✓ | ✓ | ✓ | ✓ | ✗ |
| View Reminders | ✓ | ✓ | ✓ | ✓ | ✓ | ✗ |
| Send Bulk | ✓ | ✓ | ✓ | ✗ | ✗ | ✗ |
| View Payment Initiator | ✓ | ✓ | ✓ | ✓ | ✓ | ✗ |

## Configuration

### Environment Variables

```bash
# SMS Configuration (Optional)
SMS_API_URL=https://api.sms.co.ke/send
SMS_API_TOKEN=your_token
SMS_SENDER_ID=AGS

# Email Configuration
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=info@agsgarage.ke
MAIL_FROM_NAME="AGS Garage"
```

### Enable/Disable Features

```php
// In config/services.php

'reminders' => [
    'sms_enabled' => env('SMS_API_TOKEN') != null,
    'email_enabled' => env('MAIL_DRIVER') != null,
    'max_retries' => 3,
    'retry_interval_hours' => 24,
    'auto_send_overdue' => false, // Auto-send on due date
    'reminder_days_before_due' => 3, // Send 3 days before due
],
```

## Logging & Audit Trail

All reminder activities are logged:

```php
// PaymentReminderLog entries
- action: sent        // Successfully sent
- action: failed      // Failed to send
- action: read        // Customer read reminder
- action: clicked     // Customer clicked payment link
- action: retried     // Retried failed reminder
```

View logs:

```php
$reminder = PaymentReminder::find($id);
$logs = $reminder->logs;

foreach ($logs as $log) {
    echo $log->action;     // sent, failed, read, etc.
    echo $log->details;    // Details about the action
    echo $log->created_at; // When it happened
}
```

## Troubleshooting

### SMS Not Sending

**Issue:** SMS reminders fail
**Solutions:**
1. Check SMS API credentials in `.env`
2. Verify phone number format is correct
3. Check SMS provider balance/credits
4. Review logs: `storage/logs/laravel.log`

### Email Not Sending

**Issue:** Email reminders fail
**Solutions:**
1. Configure MAIL settings in `.env`
2. Check SMTP credentials
3. Verify sender email address
4. Check spam folder
5. Review logs: `storage/logs/laravel.log`

### Reminders Not Appearing

**Issue:** Remind history is empty
**Solutions:**
1. Run migration: `php artisan migrate`
2. Check user permissions
3. Verify invoice exists
4. Check database for orphaned reminders

### Duplicate Reminders

**Prevent:**
- System tracks sent reminders
- Check history before sending new one
- Use bulk reminder for better control

## Best Practices

### 1. Communication

- **Timing:** Send reminders 3 days before due date
- **Frequency:** Max 1 reminder per week for same invoice
- **Message:** Keep custom messages professional and brief

### 2. Bulk Operations

- **Filter wisely:** Use status filters to target right invoices
- **Schedule:** Send in business hours for SMS
- **Review:** Check success rate before next batch

### 3. Tracking

- **Monitor:** Review reminder effectiveness monthly
- **Analyze:** Track which reminders lead to payments
- **Adjust:** Modify templates based on response rates

### 4. Compliance

- **GDPR:** Respect customer communication preferences
- **Unsubscribe:** Provide opt-out mechanism
- **Data:** Never log sensitive information
- **Privacy:** Encrypt customer phone/email

## Monitoring

### View Reminder Statistics

```php
$stats = NotificationService::getReminderStats(30); // Last 30 days

// Returns:
[
    'total_sent' => 150,
    'total_read' => 95,
    'success_rate' => 87.5,
    'by_type' => [
        'sms' => 80,
        'email' => 50,
        'both' => 20,
    ],
    'by_status' => [
        'sent' => 145,
        'failed' => 5,
        'read' => 95,
    ]
]
```

### Dashboard Metrics

Admin Dashboard shows:
- Total reminders sent this month
- Success rate percentage
- Failed reminders count
- Most active reminder senders

## Advanced Features

### Scheduled Reminders (Future)

```php
// Auto-send 3 days before due date
Schedule::call(function () {
    PaymentReminder::automatedReminder();
})->daily()->at('09:00');
```

### Reminder Templates (Future)

```php
// Use pre-defined templates
$reminder->template = 'overdue_3_days';
$reminder->send();
```

### Analytics (Future)

```php
// Track which reminders are most effective
PaymentReminder::effectiveness()
    ->byType()
    ->byCustomer()
    ->byPaymentMethod()
    ->get();
```

## Migration & Setup

### Run Migration

```bash
php artisan migrate
```

### Create Test Records

```bash
php artisan tinker

// Create test reminder
PaymentReminder::create([
    'invoice_id' => 1,
    'customer_id' => 1,
    'sent_by' => 1,
    'notification_type' => 'both',
    'phone' => '254701234567',
    'email' => 'customer@example.com',
    'sent_at' => now(),
]);
```

## Support & Documentation

- Full API docs: `API_ENDPOINTS.md`
- M-Pesa integration: `MPESA_INTEGRATION_GUIDE.md`
- Dashboard guide: `DASHBOARD_SETUP_GUIDE.md`

## Version History

- **v1.0.0** (2026-03-10) - Initial release with payment tracking and reminders

---

**Last Updated:** March 10, 2026  
**Status:** Production Ready
