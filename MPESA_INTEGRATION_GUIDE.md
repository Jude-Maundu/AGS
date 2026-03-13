# M-Pesa Integration Guide

## Overview

The AGS Garage Management System includes integrated M-Pesa payment processing for instant customer invoicing and payment collection. This guide covers setup, configuration, and usage of the M-Pesa payment gateway.

## Prerequisites

1. **M-Pesa Integration Account**
   - Daraja API Console Account (https://developer.safaricom.co.ke/)
   - Business Short Code (6 digits)
   - Consumer Key & Consumer Secret
   - M-Pesa Passkey (for STK Push)

2. **Server Requirements**
   - HTTPS enabled (required by M-Pesa)
   - Public accessible domain (for callbacks)
   - cURL enabled on server

## Configuration Steps

### 1. Register M-Pesa Daraja Account

1. Visit https://developer.safaricom.co.ke/
2. Register for a developer account
3. Log in and create a new app
4. Select "M-Pesa Daraja API" product
5. Retrieve your credentials:
   - **Consumer Key**
   - **Consumer Secret**
   - **Business Short Code** (e.g., 174379)
   - **M-Pesa Passkey** (provided by Safaricom)

### 2. Environment Configuration

Add the following to your `.env` file:

```bash
# M-Pesa Configuration
MPESA_ENVIRONMENT=sandbox  # Use 'sandbox' for testing, 'production' for live
MPESA_CONSUMER_KEY=your_consumer_key_here
MPESA_CONSUMER_SECRET=your_consumer_secret_here
MPESA_BUSINESS_SHORTCODE=174379
MPESA_PASSKEY=your_passkey_here
MPESA_CALLBACK_URL=https://youromain.com/api/mpesa/callback
```

### 3. Configure Callback URL in Daraja Console

1. Log in to Daraja Console
2. Go to your app settings
3. Set Callback URLs:
   - **Confirmation URL**: `https://yourdomain.com/api/mpesa/callback`
   - **Validation URL**: `https://yourdomain.com/api/mpesa/callback`

4. Enable C2B (Customer 2 Business) registration

### 4. Test Mode Setup

#### Register Short Code (Test/Production)

Run the following command to register your short code:

```bash
curl --location --request POST 'https://api.safaricom.co.ke/mpesa/c2b/v1/registerurl' \
  --header 'Authorization: Bearer [access_token]' \
  --header 'Content-Type: application/json' \
  --data \
  '{
     "ShortCode": "174379",
     "ResponseType": "Completed",
     "ConfirmationURL": "https://yourdomain.com/api/mpesa/callback",
     "ValidationURL": "https://yourdomain.com/api/mpesa/callback"
  }'
```

#### Test Credentials

For sandbox testing, use these test phone numbers:
- **254708374149** - Valid number for testing
- Amount: Any amount between 1-30,000 KES
- PIN: 123456

## Usage

### 1. Payment Form Access

Customers access payment form via invoice:

```
https://yourdomain.com/payments/invoice/{invoice_id}
```

### 2. M-Pesa STK Push Flow

1. Customer enters phone number and amount
2. System sends STK Push request to M-Pesa
3. Phone prompts customer with USSD menu
4. Customer enters M-Pesa PIN
5. Payment completion callback received
6. Invoice updated automatically

### 3. Manual Payment Recording

Admins and secretaries can record manual payments:
- Bank transfers
- Cash payments
- Cheque payments

### 4. Invoice Payment Status

Automatic status updates:
- **Draft**: Invoice created, not issued
- **Sent**: Invoice sent to customer
- **Partial**: Partial payment received
- **Paid**: Full payment received
- **Overdue**: Past due date with unpaid balance

## API Endpoints

### 1. Initiate M-Pesa Payment

**Request:**
```
POST /payments/invoice/{invoice_id}/mpesa
Content-Type: application/json

{
    "phone_number": "254701234567",
    "amount": 10000
}
```

**Response (Success):**
```json
{
    "success": true,
    "message": "STK Push sent! Please enter your M-Pesa PIN on your phone",
    "payment_id": "abc123def456"
}
```

### 2. Check Payment Status

**Request:**
```
GET /payments/{payment_id}/check-status
```

**Response:**
```json
{
    "success": true,
    "status": "completed",
    "message": "Payment successful!"
}
```

### 3. Record Manual Payment

**Request:**
```
POST /payments/invoice/{invoice_id}/manual
Content-Type: application/json

{
    "amount": 10000,
    "payment_method": "bank|cash|check",
    "reference": "Optional reference",
    "notes": "Optional notes"
}
```

### 4. M-Pesa Callback

**Endpoint:** `POST /api/mpesa/callback`

Automatic callback handling for:
- Payment confirmation
- Invoice status update
- Payment record creation
- Customer notifications

## Fee Structure

### M-Pesa Charges

M-Pesa charges are deducted by Safaricom from the transaction amount:

| Amount Range | Charge |
|---|---|
| 1 - 49 KES | 0 KES |
| 50 - 100 KES | 0.99 KES |
| 101 - 1,000 KES | 1.08 KES |
| 1,001 - 10,000 KES | 54 KES |
| 10,001 - 100,000 KES | 108 KES |
| 100,001 - 800,000 KES | 216 KES |

### Commission Setup (Optional)

Configure commission in `DashboardSeeder.php`:

```php
'transaction_commission' => 2.5, // 2.5% commission
```

## Troubleshooting

### Issue: Invalid Phone Number

**Solution:**
- Use format: 254XXXXXXXXX or 07XXXXXXXXX
- Must be 10-12 digits
- Must be registered M-Pesa number

### Issue: STK Push Not Received

**Solutions:**
1. Verify phone number is correct
2. Check Daraja credentials
3. Ensure callback URL is HTTPS
4. Check server logs for timeout errors
5. Verify phone has M-Pesa active

### Issue: Callback Not Processing

**Solutions:**
1. Verify callback URL is public and accessible
2. Check firewall rules
3. Ensure CORS is properly configured
4. Check application logs
5. Verify callback IP is whitelisted (if applicable)

### Issue: "Invalid consumer key/secret"

**Solution:**
- Verify credentials in `.env` file
- Ensure no extra spaces or quotes
- Check Daraja console for correct credentials
- Regenerate credentials if needed

### Issue: "Short code invalid"

**Solution:**
- Register short code in Daraja console
- Ensure short code matches `.env` configuration
- Wait 24-48 hours for propagation in some cases

## Security Considerations

### 1. Environment Variables

Never commit `.env` file with real credentials:

```bash
# .env.example - Safe to commit
MPESA_CONSUMER_KEY=your_consumer_key_here
MPESA_CONSUMER_SECRET=your_consumer_secret_here
```

### 2. HTTPS Requirement

M-Pesa requires HTTPS for all endpoints:

```bash
# Force HTTPS in app
'APP_URL' => 'https://yourdomain.com'
```

### 3. Callback Verification

Validate all callbacks are from Safaricom:

```php
// AutoVerified in PaymentGatewayService@processCallback
Log::info('Callback verified', ['source' => 'mpesa']);
```

### 4. PCI DSS Compliance

- Never store full M-Pesa account numbers
- Store only masked phone numbers
- Encrypt sensitive payment data
- Regular security audits

## Testing Checklist

- [ ] Console credentials added to `.env`
- [ ] Callback URL registered in Daraja
- [ ] HTTPS enabled on domain
- [ ] Payment form accessible
- [ ] Test M-Pesa payment with test credentials
- [ ] Verify callback processing
- [ ] Check invoice status updates
- [ ] Test refund functionality
- [ ] Verify payment history displays
- [ ] Test manual payment recording

## Production Deployment

### Pre-Production Checklist

1. **Credentials**
   - [ ] Production M-Pesa credentials obtained
   - [ ] `.env` updated with production values
   - [ ] Staging tested with production credentials

2. **Security**
   - [ ] HTTPS certificate installed
   - [ ] Firewall rules verified
   - [ ] Callback IP whitelisted (if required)
   - [ ] IP restrictions removed for API

3. **Integration**
   - [ ] Database backups automated
   - [ ] Payment logs enabled
   - [ ] Error monitoring configured
   - [ ] Support contacts updated

4. **Testing**
   - [ ] Full payment flow tested
   - [ ] Refund flow tested
   - [ ] Callback processing verified
   - [ ] Multiple phone numbers tested
   - [ ] Various payment amounts tested

### Go-Live Process

1. Switch `MPESA_ENVIRONMENT` to `production`
2. Update `MPESA_CALLBACK_URL` to production domain
3. Register production short code
4. Run production test transactions
5. Monitor logs for 24 hours
6. Communicate with secretaries about go-live

## Support & Documentation

### Safaricom Resources

- [Daraja Developer Portal](https://developer.safaricom.co.ke/)
- [M-Pesa API Documentation](https://developer.safaricom.co.ke/docs)
- [Technical Support](https://support.safaricom.co.ke/)

### Troubleshooting Commands

Check payment status:

```bash
# View M-Pesa payment logs
tail -f storage/logs/laravel.log | grep -i mpesa

# Check database payments
php artisan tinker
>>> Payment::where('payment_method', 'mpesa')->latest()->take(10)->get();
```

## Monitoring & Maintenance

### Daily Checks

```bash
# Check system status
php artisan payment:verify-system-health

# Monitor failed payments
php artisan payment:check-pending-transactions
```

### Monthly Reports

Generate payment reports:

```bash
# Revenue by payment method
php artisan payment:revenue-report --method=mpesa --month=current

# Failed transaction analysis
php artisan payment:failed-transactions --days=30
```

## Advanced Features (Roadmap)

- [ ] Payment plans/installments
- [ ] Recurring payments/subscriptions
- [ ] Multi-currency support
- [ ] Webhook retries
- [ ] Advanced fraud detection
- [ ] Payment reconciliation automation
- [ ] SMS/Email payment reminders
- [ ] Payment analytics dashboard
