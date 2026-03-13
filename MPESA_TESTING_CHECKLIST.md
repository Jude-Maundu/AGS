# M-Pesa Integration Testing Checklist

## ✅ COMPLETED SETUP

All required components are now in place:
- ✅ Customer model with accessor methods
- ✅ Customer list view fixed to display user data correctly  
- ✅ Invoice details AJAX endpoint (`/admin/payments/{invoice}/get-details`)
- ✅ Payment form with auto-fill functionality
- ✅ M-Pesa callback CSRF exemption
- ✅ MpesaCallbackController with detailed logging
- ✅ M-Pesa OAuth token authentication
- ✅ STK Push endpoint integration

---

## 🧪 TESTING SEQUENCE

### PHASE 1: Verify Customer Creation & Display
**Objective:** Ensure new customers appear in the customer list

**Steps:**
1. Navigate to `/admin/customers`
2. Click "Add New Customer" button
3. Fill in the form:
   - First Name: `John`
   - Last Name: `Doe`
   - Email: `john.doe@example.com`
   - Phone: `254712345678`
   - Address: `123 Main Street`
4. Submit the form
5. **Verify:** New customer appears in the list with:
   - ✅ Name displaying correctly
   - ✅ Email displaying correctly  
   - ✅ Phone displaying correctly
   - ✅ Customer ID formatted correctly (CUST-00001, etc)

**Expected Result:** Customer visible immediately with all fields populated

---

### PHASE 2: Verify Invoice & Auto-Fill
**Objective:** Test invoice selection and customer phone auto-fill

**Prerequisites:**
- Must have at least one customer (from Phase 1)
- Must have at least one invoice assigned to that customer

**Steps:**
1. Create an invoice for the customer (if not already present)
   - Go to `/admin/invoices` → Create New
   - Select the customer from Phase 1
   - Add line items
   - Create invoice
2. Navigate to `/admin/payments/create`
3. In the "Select Invoice" dropdown, click and search for the invoice
4. **SELECT** the invoice from the dropdown
5. **Verify:** 
   - ✅ Invoice number auto-fills in the field
   - ✅ Amount field auto-fills with balance due
   - ✅ **M-Pesa Phone field auto-fills** with customer phone (254712345678)
   - ✅ Browser console shows no errors in `fetchInvoiceDetails` call

**Expected Result:** Phone number auto-populates in M-Pesa phone field within 1 second

**Debug Tips:**
- Open Browser DevTools (F12) → Console tab
- You should see: `Invoice details loaded: {success: true, customer: {phone: "254712345678"}, ...}`
- If error, check: Network tab → `/admin/payments/X/get-details` response

---

### PHASE 3: Send STK Push
**Objective:** Test M-Pesa STK push initiation

**Prerequisites:**
- Completed Phase 2 with phone auto-filled
- Have valid M-Pesa account credentials (MPESA_CONSUMER_KEY, MPESA_CONSUMER_SECRET in .env)

**Steps:**
1. With payment form filled:
   - Invoice selected ✅
   - Phone auto-filled ✅
   - Amount shows balance due ✅
2. Select "M-Pesa" as payment method (if not already selected)
3. Review the "M-Pesa Phone" field shows: `254712345678` (or customer phone)
4. **Click "Send STK Push"** button
5. **Verify on phone:**
   - ✅ M-Pesa prompt appears on phone within 30 seconds
   - ✅ Prompt shows correct amount
   - ✅ Prompt is for "AGS" or business name
6. **Check browser:**
   - ✅ Page shows "Waiting for payment confirmation..."
   - ✅ Polling every 2 seconds (check Network tab)
   - ✅ No JavaScript errors in console

**Expected Result:** M-Pesa STK prompt sent to phone, interface shows waiting screen

**Debug Tips:**
- Check `/storage/logs/laravel.log` for:
  ```
  [INFO] STK Push request sent successfully
  [INFO] Checkout ID: xxxxx
  ```
- If no prompt on phone:
  - Verify phone number is correct format (254712345678)
  - Check M-Pesa app is installed and active on phone
  - Verify .env has valid credentials

---

### PHASE 4: Complete Payment & Verify Auto-Recording
**Objective:** Complete M-Pesa transaction and confirm auto-recording

**Prerequisites:**
- STK push sent to phone ✅
- M-Pesa prompt visible on phone ✅
- ngrok tunnel running (for callback delivery)

**Steps:**
1. On phone's M-Pesa prompt:
   - Enter M-Pesa PIN
   - Confirm transaction
   - Wait for success message
2. **On browser:**
   - Wait for payment confirmation message
   - Status should change from "Waiting..." to "Payment Confirmed"
   - Click refresh if needed
3. **Navigate to invoices:**
   - Go to `/admin/invoices`
   - Find the invoice used in payment
   - **Verify:**
     - ✅ Invoice status changed to "Paid" or "Partial"
     - ✅ Paid amount updated correctly
     - ✅ Balance due is $0 (if full payment)
4. **Navigate to payments:**
   - Go to `/admin/payments`
   - **Verify:** New payment record created with:
     - ✅ Invoice reference correct
     - ✅ Amount matches
     - ✅ Status: "Completed" or "Success"
     - ✅ Payment method: "M-Pesa"

**Expected Result:** Payment auto-recorded, invoice marked as paid

**Debug Tips:**
- Check `/storage/logs/laravel.log` for callback success:
  ```
  ===== M-PESA CALLBACK RECEIVED =====
  [INFO] Payment recorded successfully
  [INFO] CheckoutRequestID: xxxxx
  [INFO] Payment created with ID: N
  ```
- If callback not received:
  - Verify ngrok tunnel active: `pgrep -f "ngrok"`
  - Check Daraja console callback URL matches ngrok URL
  - Confirm callback URL in config: `MPESA_CALLBACK_URL`

---

## 🔍 VERIFICATION CHECKLIST

### Database Records
After successful payment, verify database:

```sql
-- Check payment created
SELECT * FROM payments WHERE invoice_id = X ORDER BY created_at DESC LIMIT 1;

-- Check M-Pesa transaction logged
SELECT * FROM mpesa_transactions WHERE checkout_request_id = 'xxx' LIMIT 1;

-- Check invoice status updated
SELECT id, invoice_number, status, balance_due, paid_amount FROM invoices WHERE id = X;
```

### Log Files
Check `/storage/logs/laravel.log` for:
- ✅ STK Push initiation: `STK Push request sent successfully`
- ✅ Status polling: `Querying M-Pesa payment status`
- ✅ Callback receipt: `===== M-PESA CALLBACK RECEIVED =====`
- ✅ Payment recording: `Payment recorded successfully`

### API Responses
Open browser DevTools → Network tab:
- ✅ `POST /admin/payments/send-stk-push` → 200 OK
- ✅ `GET /admin/payments/check-stk-status/:id` → 200 OK (multiple calls)
- ✅ `POST /api/mpesa/callback` → 200 OK (when M-Pesa sends callback)

---

## ⚠️ COMMON ISSUES & SOLUTIONS

### Issue: "Phone number auto-fill not working"
**Solution:**
1. Verify customer has phone number: Check Users table
2. Verify invoice is linked to customer
3. Check browser console for errors
4. Verify route defined: `Route::get('admin/payments/{invoice}/get-details', ...)`
5. Test directly: Visit `/admin/payments/1/get-details` in browser (replace 1 with invoice ID)

### Issue: "STK Push fails with 400 error"
**Solution:**
1. Verify M-Pesa credentials in `.env`:
   - `MPESA_CONSUMER_KEY`
   - `MPESA_CONSUMER_SECRET`
   - `MPESA_BUSINESS_SHORTCODE`
   - `MPESA_PASSKEY`
2. Check OAuth token generation is working
3. Verify phone number format: Must be `254XXXXXXXXX` (not +254 or 07)
4. Check M-Pesa account has STK Push enabled in Daraja console

### Issue: "Callback not received"
**Solution:**
1. Verify ngrok tunnel active: 
   ```bash
   pgrep -f "ngrok" # Should return process ID
   curl https://api.ngrok.com/tunnels # If ngrok auth token set
   ```
2. Check Daraja console callback URL:
   - Should match: `https://[ngrok-id].ngrok-free.dev/api/mpesa/callback`
3. Verify CSRF exemption in middleware:
   - File: `/app/Http/Middleware/VerifyCsrfToken.php`
   - Should include: `'api/mpesa/*'`
4. Test callback endpoint directly:
   ```bash
   curl -X POST https://your-ngrok-url/api/mpesa/callback
   # Should return 200 (not 419 CSRF error)
   ```

### Issue: "Customer doesn't appear in customer list"
**Solution:**
1. Verify customer created with user linked:
   ```sql
   SELECT customers.id, users.name, users.email FROM customers 
   JOIN users ON customers.user_id = users.id;
   ```
2. Refresh page (clear browser cache if needed)
3. Check for PHP errors: View `/storage/logs/laravel.log`
4. Verify view is using correct field: `{{ $customer->user->name }}`

### Issue: "Invoice amount not pre-filling"
**Solution:**
1. Verify invoice has correct `balance_due` value
2. Check invoice query loads customer relationship
3. Inspect Network tab → `/admin/payments/{id}/get-details`
4. Verify response JSON includes `balance_due` field

---

## 📋 SUCCESS CRITERIA

✅ **All tests complete when:**
1. New customers created and visible in list
2. Invoice selection auto-fills phone field
3. STK Push sends to phone successfully
4. M-Pesa payment completed on phone
5. Payment auto-recorded in system
6. Invoice status updated to "Paid"
7. All log entries show success states

---

## 🚀 NEXT STEPS (After Successful Testing)

1. **Production Deployment:**
   - Remove debug logging from MpesaCallbackController
   - Update M-Pesa Daraja console callback URL to production domain
   - Switch to production M-Pesa endpoints (if using sandbox)

2. **Security Hardening:**
   - Add API key validation to M-Pesa endpoints
   - Implement webhook signature verification
   - Add rate limiting to STK Push endpoint

3. **User Experience:**
   - Add email notifications on payment success
   - Add SMS notifications to customer phone
   - Implement payment receipt generation
   - Add payment history to customer portal

4. **Monitoring:**
   - Set up log aggregation (CloudWatch, Papertrail, etc)
   - Create alerts for failed payments
   - Monitor M-Pesa API response times
   - Track STK Push success rate

---

**Last Updated:** $(date)
**Status:** Ready for Testing ✅
