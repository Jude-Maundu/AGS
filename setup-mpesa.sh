#!/bin/bash

# AGS M-Pesa Payment Integration Setup Script
# This script automates the setup of M-Pesa payment integration

set -e

echo "╔════════════════════════════════════════════════════════════╗"
echo "║     AGS GARAGE - M-PESA PAYMENT INTEGRATION SETUP          ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo ""

# Colors for output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Check if .env exists
if [ ! -f .env ]; then
    echo -e "${RED}✗ .env file not found${NC}"
    echo "Please create .env file before running this script"
    exit 1
fi

echo -e "${YELLOW}Step 1: Checking M-Pesa Configuration${NC}"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

# Check if M-Pesa environment variables are set
if ! grep -q "MPESA_CONSUMER_KEY" .env; then
    echo -e "${YELLOW}M-Pesa environment variables not found in .env${NC}"
    echo ""
    echo "Please configure M-Pesa credentials in your .env file:"
    echo ""
    echo "MPESA_ENV=sandbox"
    echo "MPESA_CONSUMER_KEY=your_key_here"
    echo "MPESA_CONSUMER_SECRET=your_secret_here"
    echo "MPESA_BUSINESS_SHORTCODE=174379"
    echo "MPESA_PASSKEY=your_passkey_here"
    echo "MPESA_CALLBACK_URL=https://yourdomain.com/api/mpesa/callback"
    echo ""
    read -p "Have you configured M-Pesa credentials in .env? (y/n) " -n 1 -r
    echo ""
    if [[ ! $REPLY =~ ^[Yy]$ ]]; then
        exit 1
    fi
fi

echo -e "${GREEN}✓ M-Pesa environment variables found${NC}"
echo ""

echo -e "${YELLOW}Step 2: Running Database Migrations${NC}"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

php artisan migrate --force

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Database migrations completed${NC}"
else
    echo -e "${RED}✗ Database migration failed${NC}"
    exit 1
fi
echo ""

echo -e "${YELLOW}Step 3: Testing M-Pesa Connection${NC}"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

# Test M-Pesa configuration
php artisan tinker --execute="
\$service = new App\Services\PaymentGatewayService();
if (\$service->isConfigured()) {
    echo '✓ M-Pesa is configured correctly' . PHP_EOL;
    \$token = \$service->getAccessToken();
    if (\$token) {
        echo '✓ Successfully obtained M-Pesa access token' . PHP_EOL;
    } else {
        echo '✗ Failed to obtain access token' . PHP_EOL;
        echo '⚠ Check your credentials in .env file' . PHP_EOL;
    }
} else {
    echo '✗ M-Pesa is not configured' . PHP_EOL;
    echo '⚠ Please set M-Pesa environment variables' . PHP_EOL;
}
" 2>/dev/null || echo -e "${YELLOW}⚠ Could not test M-Pesa connection${NC}"

echo ""

echo -e "${YELLOW}Step 4: Clearing Cache${NC}"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

php artisan cache:clear
php artisan config:clear
php artisan view:clear

echo -e "${GREEN}✓ Cache cleared${NC}"
echo ""

echo -e "${YELLOW}Step 5: Setup Complete!${NC}"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""

echo -e "${GREEN}M-Pesa Integration Setup Completed!${NC}"
echo ""
echo "Next steps:"
echo ""
echo "1. Start your development server:"
echo "   ${YELLOW}php artisan serve${NC}"
echo ""
echo "2. Access the payment form:"
echo "   ${YELLOW}http://localhost:8000/payments/invoice/{invoice_id}${NC}"
echo ""
echo "3. Test with sandbox credentials:"
echo "   - Phone: 254708374149"
echo "   - Amount: 1-30000 KES"
echo "   - PIN: 123456"
echo ""
echo "4. For production deployment:"
echo "   - Update MPESA_ENV to 'production'"
echo "   - Update credentials to production values"
echo "   - Register callback URL in Daraja console"
echo ""
echo "Documentation:"
echo "  - MPESA_INTEGRATION_GUIDE.md - Complete integration guide"
echo "  - MPESA_ENV_SETUP.md - Environment configuration"
echo "  - API_ENDPOINTS.md - API endpoints reference"
echo ""
echo -e "${GREEN}Happy coding! 🚀${NC}"
