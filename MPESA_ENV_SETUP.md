# M-Pesa Environment Configuration

Add the following variables to your `.env` file for M-Pesa integration:

```bash
# ===================================
# M-PESA PAYMENT GATEWAY CONFIGURATION
# ===================================

# M-Pesa Environment: 'sandbox' for testing, 'production' for live
MPESA_ENV=sandbox

# Consumer Key (from Daraja Console)
# Get from: https://developer.safaricom.co.ke/
MPESA_CONSUMER_KEY=your_consumer_key_here

# Consumer Secret (from Daraja Console)
# Get from: https://developer.safaricom.co.ke/
MPESA_CONSUMER_SECRET=your_consumer_secret_here

# Business Short Code (6-digit code from Safaricom)
# Example: 174379
MPESA_BUSINESS_SHORTCODE=174379

# M-Pesa Passkey (provided by Safaricom for STK Push)
# Different from consumer secret
MPESA_PASSKEY=your_passkey_here

# Callback URL (must be HTTPS and publicly accessible)
# Example: https://agsgarage.co.ke/api/mpesa/callback
MPESA_CALLBACK_URL=https://yourdomain.com/api/mpesa/callback

# Optional: M-Pesa Transaction Commission (percentage)
# Default: 0 (no commission)
MPESA_COMMISSION_PERCENT=0

# Optional: Account prefix for reconciliation
# Default: AGS (used in account reference)
MPESA_ACCOUNT_PREFIX=AGS
```

## Setup Instructions

### Step 1: Register Daraja Account
1. Visit https://developer.safaricom.co.ke/
2. Create account and verify email
3. Log in to console
4. Create new application
5. In Settings, you'll find:
   - **Consumer Key**
   - **Consumer Secret**

### Step 2: Get Passkey & ShortCode
1. Contact Safaricom support
2. RequestSTK Push Passkey
3. Request Business Short Code (if not already assigned)

### Step 3: Update .env File
```bash
MPESA_ENV=sandbox
MPESA_CONSUMER_KEY=xxxxxxxxxxxxx
MPESA_CONSUMER_SECRET=xxxxxxxxxxxxx
MPESA_BUSINESS_SHORTCODE=174379
MPESA_PASSKEY=xxxxxxxxxxxxx
MPESA_CALLBACK_URL=https://yoursite.com/api/mpesa/callback
```

### Step 4: Register Callback URL
1. Log in to Daraja Console
2. Go to Settings
3. Add Callback URLs:
   - Confirmation URL: `https://yoursite.com/api/mpesa/callback`
   - Validation URL: `https://yoursite.com/api/mpesa/callback`

### Step 5: Test Configuration
```bash
# Test M-Pesa connection
php artisan tinker
>>> $service = new \App\Services\PaymentGatewayService();
>>> $service->isConfigured();
// Should return: true

# Get access token
>>> $token = $service->getAccessToken();
>>> dd($token); // Should show token string
```

## Testing Phone Numbers (Sandbox)

Use these phone numbers for testing in sandbox mode:
- **254708374149** - Valid test number
- Use amount between 1-30,000 KES
- M-Pesa PIN: 123456

## Switching from Sandbox to Production

When ready for production:

1. Change `.env`:
   ```bash
   MPESA_ENV=production
   MPESA_CALLBACK_URL=https://yourdomain.com/api/mpesa/callback
   ```

2. Update credentials to production values

3. Test with real transactions

4. Monitor logs for issues

## Security Notes

- Never commit .env file with real credentials
- Use strong passkey from Safaricom
- Enable HTTPS (required by M-Pesa)
- Regularly rotate credentials
- Monitor transactions for fraud
- Keep consumer secret secure
