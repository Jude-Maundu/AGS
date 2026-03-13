#!/bin/bash

# M-Pesa STK Push Testing Script
# This script tests the M-Pesa STK push integration

echo "=== M-Pesa STK Push Configuration Check ==="
echo ""

# Check if .env file exists
if [ ! -f .env ]; then
    echo "❌ .env file not found"
    exit 1
fi

echo "✅ .env file found"
echo ""

# Check M-Pesa configuration
echo "=== M-Pesa Configuration ==="
grep "MPESA_" .env

echo ""
echo "=== Testing M-Pesa Gateway Service ==="
echo "Checking if PaymentGatewayService is configured..."

php artisan tinker << 'EOF'
$gateway = app(\App\Services\PaymentGatewayService::class);
echo "Gateway initialized: " . ($gateway ? "✅ Yes\n" : "❌ No\n");
echo "Gateway configured: " . ($gateway->isConfigured() ? "✅ Yes\n" : "❌ No (Check M-Pesa credentials)\n");
EOF

echo ""
echo "=== Key Files Check ==="

files=(
    "app/Http/Controllers/Admin/PaymentController.php"
    "app/Http/Controllers/MpesaCallbackController.php"
    "app/Models/MpesaTransaction.php"
    "database/migrations/2026_03_11_103618_create_mpesa_transactions_table.php"
    "resources/views/admin/payments/create.blade.php"
)

for file in "${files[@]}"; do
    if [ -f "$file" ]; then
        echo "✅ $file"
    else
        echo "❌ $file"
    fi
done

echo ""
echo "=== Routes Check ==="
php artisan route:list | grep -i mpesa

echo ""
echo "=== Next Steps ==="
echo "1. Verify ngrok is running: ngrok http 8000"
echo "2. Test STK push by:"
echo "   - Go to: http://127.0.0.1:8000/admin/payments/create"
echo "   - Select Invoice"
echo "   - Choose 'M-Pesa' payment method"
echo "   - Enter: 254712345678"
echo "   - Amount: Test amount"
echo "   - Click 'Send STK Push'"
echo ""
echo "3. Check logs: tail -f storage/logs/laravel.log"
