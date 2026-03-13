# M-Pesa Payment Integration - Complete Feature Documentation

## Overview

The AGS Garage Management System includes a fully integrated M-Pesa payment gateway enabling instant customer payment processing for invoices. Customers can make payments directly from their M-Pesa accounts with a simple STK Push prompt.

## Features

### 1. **STK Push Payment**
- Automatic M-Pesa prompt sent to customer phone
- No need for USSD code entry
- Real-time payment confirmation
- Instant invoice status update

### 2. **Multiple Payment Methods**
- **M-Pesa**: Instant digital payment
- **Bank Transfer**: Manual recording
- **Cash**: Track cash payments
- **Cheque**: Record cheque deposits

### 3. **Payment Management**
- View payment history per invoice
- Print payment receipts
- Refund M-Pesa payments
- Payment reconciliation

### 4. **Security Features**
- HTTPS requirement (production)
- Token-based API authentication
- Role-based access control
- Audit logging of all transactions

## File Structure

```
AGS/
├── app/
│   ├── Services/
│   │   └── PaymentGatewayService.php       # M-Pesa API integration
│   │   └── DashboardService.php            # Utility functions
│   └── Http/
│       └── Controllers/
│           └── PaymentController.php       # Payment processing
├── database/
│   └── migrations/
│       └── 2026_03_10_000000_add_mpesa_fields_to_payments_table.php
├── resources/
│   └── views/
│       └── payments/
│           ├── show.blade.php              # Payment form
│           ├── history.blade.php           # Payment history
│           └── receipt.blade.php           # Payment receipt
├── routes/
│   └── web.php                             # Payment routes
├── MPESA_INTEGRATION_GUIDE.md              # Complete setup guide
├── MPESA_ENV_SETUP.md                      # Environment configuration
├── setup-mpesa.sh                          # Automated setup script
└── API_ENDPOINTS.md                        # API documentation
```

## Installation & Setup

### Quick Setup (Automated)

```bash
# Make setup script executable
chmod +x setup-mpesa.sh

# Run automated setup
./setup-mpesa.sh
```

### Manual Setup

1. **Update .env file** with M-Pesa credentials:

```bash
MPESA_ENV=sandbox
MPESA_CONSUMER_KEY=your_key
MPESA_CONSUMER_SECRET=your_secret
MPESA_BUSINESS_SHORTCODE=174379
MPESA_PASSKEY=your_passkey
MPESA_CALLBACK_URL=https://yourdomain.com/api/mpesa/callback
```

2. **Run migrations**:

```bash
php artisan migrate
```

3. **Clear cache**:

```bash
php artisan cache:clear
php artisan config:clear
```

4. **Start server**:

```bash
php artisan serve
```

## Usage

### For Customers

1. Navigate to invoice payment page:
   ```
   /payments/invoice/{invoice_id}
   ```

2. Choose M-Pesa payment:
   - Enter registered M-Pesa phone number
   - Enter payment amount
   - Click "Send M-Pesa Prompt"

3. Confirm payment:
   - Phone receives STK Push prompt
   - Enter M-Pesa PIN
   - Payment completes

4. View receipt:
   - Automatic receipt generation
   - Download or print option
   - Email receipt (optional)

### For Admin/Secretary

1. **Record manual payment**:
   - Payment form → Manual Payment section
   - Select payment method (bank, cash, cheque)
   - Enter amount and reference
   - Save payment

2. **View payment history**:
   - Invoice → View Payment History
   - See all payments and dates
   - Download receipts

3. **Process refund**:
   - Payment history → Refund button
   - Only for M-Pesa payments
   - Automatic refund to customer

## API Endpoints

### Payment Operations

#### 1. Display Payment Form
```
GET /payments/invoice/{invoice_id}
```

#### 2. Initiate M-Pesa Payment
```
POST /payments/invoice/{invoice_id}/mpesa
Content-Type: application/json

{
    "phone_number": "254701234567",
    "amount": 10000
}

Response:
{
    "success": true,
    "message": "STK Push sent!",
    "payment_id": "abc123"
}
```

#### 3. Check Payment Status
```
GET /payments/{payment_id}/check-status

Response:
{
    "success": true,
    "status": "completed",
    "message": "Payment successful!"
}
```

#### 4. Record Manual Payment
```
POST /payments/invoice/{invoice_id}/manual
Content-Type: application/json

{
    "amount": 10000,
    "payment_method": "bank|cash|check",
    "reference": "Optional ref",
    "notes": "Optional notes"
}

Response:
{
    "success": true,
    "message": "Payment recorded successfully"
}
```

#### 5. View Payment History
```
GET /payments/{invoice_id}/history

Response: Payment history page HTML
```

#### 6. Get Payment Receipt
```
GET /payments/{payment_id}/receipt

Response: Receipt page HTML (printable)
```

#### 7. Initiate Refund
```
POST /payments/{payment_id}/refund
(Admin only)

Response:
{
    "success": true,
    "message": "Refund initiated successfully"
}
```

#### 8. M-Pesa Callback (Automatic)
```
POST /api/mpesa/callback
(Safaricom → Server)

Processes:
- Payment completion
- Invoice status update
- Receipt generation
- Notification sending
```

## Database Schema

### payments table

```sql
CREATE TABLE payments (
    id BIGINT PRIMARY KEY,
    invoice_id BIGINT FOREIGN KEY,
    customer_id BIGINT FOREIGN KEY,
    amount DECIMAL(10,2),
    payment_method VARCHAR(50),
    status VARCHAR(20),         -- pending, completed, failed
    reference VARCHAR(255),     -- M-Pesa code or bank ref
    mpesa_phone VARCHAR(20),    -- Customer phone for M-Pesa
    checkout_request_id VARCHAR(255), -- M-Pesa STK Push ID
    merchant_request_id VARCHAR(255), -- M-Pesa request ID
    paid_at TIMESTAMP,
    recorded_by BIGINT FOREIGN KEY,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (invoice_id) REFERENCES invoices(id),
    FOREIGN KEY (customer_id) REFERENCES customers(id),
    FOREIGN KEY (recorded_by) REFERENCES users(id)
);
```

## Configuration

### Environment Variables

```bash
# API Credentials
MPESA_CONSUMER_KEY=                # From Daraja console
MPESA_CONSUMER_SECRET=             # From Daraja console

# Business Configuration
MPESA_BUSINESS_SHORTCODE=174379    # 6-digit code
MPESA_PASSKEY=                     # For STK Push

# Environment
MPESA_ENV=sandbox|production       # sandbox for testing

# Callback
MPESA_CALLBACK_URL=https://...     # must be HTTPS
```

### Add to Daraja Console

1. Register Short Code:
   - Log in to https://developer.safaricom.co.ke/
   - Go to My Apps
   - Select your app
   - Add Callback URLs

2. URLs to Register:
   ```
   Confirmation: https://yourdomain.com/api/mpesa/callback
   Validation:   https://yourdomain.com/api/mpesa/callback
   ```

## Implementation Details

### PaymentGatewayService

Central service handling all M-Pesa operations:

```php
// Get access token
$token = $service->getAccessToken();

// Send STK Push
$result = $service->sendStkPush($phone, $amount, $reference);

// Query payment status
$status = $service->queryPaymentStatus($checkoutRequestId);

// Process callback
$success = $service->processCallback($callbackData);

// Send refund
$result = $service->sendB2CPayment($phone, $amount);

// Validate phone
$valid = PaymentGatewayService::validatePhoneNumber($phone);

// Format phone
$formatted = PaymentGatewayService::formatPhoneNumber($phone);
```

### PaymentController

Handles HTTP requests and orchestrates payment operations:

```php
// Display payment form
public function show(Invoice $invoice)

// Send M-Pesa prompt
public function initiateMpesa(Request $request, Invoice $invoice)

// Check payment status
public function checkStatus(Request $request, Payment $payment)

// Record manual payment
public function recordManualPayment(Request $request, Invoice $invoice)

// Handle M-Pesa callback
public function mpesaCallback(Request $request)

// Initiate refund
public function initiateRefund(Request $request, Payment $payment)

// Get payment receipt
public function receipt(Payment $payment)
```

## Payment Flow

### M-Pesa STK Push Flow

```
Customer
    ↓
[Payment Form]
    ↓
Enter Phone & Amount
    ↓
POST /payments/invoice/{id}/mpesa
    ↓
PaymentController::initiateMpesa()
    ↓
PaymentGatewayService::sendStkPush()
    ↓
Daraja API
    ↓
Customer Phone (STK Prompt)
    ↓
Customer Enters PIN
    ↓
M-Pesa Processing
    ↓
Daraja Callback
    ↓
POST /api/mpesa/callback
    ↓
PaymentGatewayService::processCallback()
    ↓
[Update Invoice Status]
    ↓
[Create Payment Record]
    ↓
Invoice: PAID/PARTIAL
```

### Manual Payment Flow

```
Secretary/Admin
    ↓
[Payment Form - Manual Section]
    ↓
Select Method & Enter Amount
    ↓
POST /payments/invoice/{id}/manual
    ↓
PaymentController::recordManualPayment()
    ↓
[Create Payment Record]
    ↓
[Update Invoice Status]
    ↓
Invoice: PAID/PARTIAL
```

## Testing

### Test Credentials (Sandbox)

```bash
Phone:    254708374149
Amount:   1-30,000 KES
PIN:      123456
```

### Test Scenarios

1. **Successful Payment**
   ```
   Amount: 5000 KES
   Result: Payment succeeds, receipt generated
   ```

2. **Insufficient Funds**
   ```
   Amount: 999999999
   Result: Payment fails with error message
   ```

3. **Manual Payment**
   ```
   Method: Cash
   Amount: 5000
   Result: Payment recorded, status updated
   ```

4. **Partial Payment**
   ```
   Invoice Total: 10000
   Payment 1: 6000
   Payment 2: 4000
   Result: Status → PAID (after 2nd payment)
   ```

## Troubleshooting

### Issue: "Invalid Phone Number"
**Solution**: Use format 254XXXXXXXXX or 07XXXXXXXXX

### Issue: "Access Token Failed"
**Solution**: 
- Check credentials in .env
- Verify Daraja app exists
- Check internet connection

### Issue: "STK Push Not Received"
**Solution**:
- Verify registered M-Pesa number
- Check if phone has M-Pesa active
- Check logs for error details

### Issue: "Callback Not Processing"
**Solution**:
- Ensure HTTPS enabled
- Register callback URL in Daraja
- Check server logs
- Verify firewall rules

## Security Considerations

### Best Practices

1. **Credentials**
   - Never commit .env with real credentials
   - Use environment variables only
   - Rotate credentials regularly

2. **HTTPS**
   - Enable in production (required)
   - Use valid SSL certificate
   - Redirect HTTP to HTTPS

3. **Access Control**
   - Admin/Secretary only for manual payments
   - Role-based route protection
   - Audit logging enabled

4. **PCI Compliance**
   - Never log full M-Pesa numbers
   - Encrypt sensitive data
   - Regular security audits

## Monitoring & Maintenance

### Daily Checks

```bash
# View recent payments
php artisan tinker
>>> Payment::latest()->take(10)->get();

# Check failed payments
>>> Payment::where('status', 'failed')->get();

# View M-Pesa logs
tail -f storage/logs/laravel.log | grep -i mpesa
```

### Payment Reports

```bash
# All payments this month
>>> Payment::where('payment_method', 'mpesa')
    ->whereMonth('created_at', now()->month)
    ->sum('amount');

# By status
>>> Payment::where('status', 'pending')->count();

# Success rate
>>> $success = Payment::where('status', 'completed')->count();
>>> $total = Payment::count();
>>> $rate = ($success / $total) * 100;
```

## Integration with Dashboard

### Payment Summary

The M-Pesa integration is reflected in:

1. **Admin Dashboard**
   - Payment revenue metrics
   - Payment method breakdown charts
   - Pending payment alerts

2. **Secretary Dashboard**
   - Overdue invoice tracking
   - Pending payment collections
   - Payment confirmation alerts

3. **Mechanic Dashboard**
   - Revenue generated (labor costs)
   - Job completion with payments

## Future Enhancements

Planned features:

- [ ] Payment reminders (SMS/Email)
- [ ] Installment plans
- [ ] Subscription billing
- [ ] Payment analytics
- [ ] Multi-currency support
- [ ] Webhook retries
- [ ] Advanced fraud detection
- [ ] Payment reconciliation automation

## Support & Resources

### Documentation
- `MPESA_INTEGRATION_GUIDE.md` - Complete setup guide
- `MPESA_ENV_SETUP.md` - Environment configuration
- `API_ENDPOINTS.md` - All API endpoints

### External Resources
- [Daraja Developer Portal](https://developer.safaricom.co.ke/)
- [M-Pesa API Docs](https://developer.safaricom.co.ke/docs)
- [Safaricom Support](https://support.safaricom.co.ke/)

### Troubleshooting
- Check logs: `storage/logs/laravel.log`
- Test connection: Run setup script
- Verify credentials: `php artisan tinker`

## License

M-Pesa integration is part of AGS System (MIT License)

## Contributors

- AGS Development Team
- Safaricom Daraja API Team

---

**Last Updated**: March 10, 2026  
**Status**: Production Ready  
**Version**: 1.0.0
