#!/bin/bash

# AGS Dashboard Setup Script
# This script automates the setup of the garage management dashboard system

echo "╔════════════════════════════════════════════════════════════╗"
echo "║   AGS - Garage Management System - Dashboard Setup         ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo ""

# Check if .env exists
if [ ! -f .env ]; then
    echo "⚠️  .env file not found. Creating from .env.example..."
    cp .env.example .env
    php artisan key:generate
fi

# Run migrations
echo "📊 Running database migrations..."
php artisan migrate --force

# Seed database
echo "🌱 Seeding database with test data..."
php artisan db:seed

# Clear caches
echo "🔄 Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

echo ""
echo "╔════════════════════════════════════════════════════════════╗"
echo "║   ✅ Setup Complete!                                       ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo ""
echo "Test Accounts Created:"
echo "────────────────────────────────────────────────────────────"
echo ""
echo "🔑 ADMIN DASHBOARD"
echo "   Email:    admin@ags.local"
echo "   Password: password"
echo "   URL:      http://localhost:8000/admin/dashboard"
echo ""
echo "📋 SECRETARY DASHBOARD"
echo "   Email:    secretary@ags.local"
echo "   Password: password"
echo "   URL:      http://localhost:8000/secretary/dashboard"
echo ""
echo "🔧 MECHANIC DASHBOARD"
echo "   Email:    mechanic1@ags.local"
echo "   Password: password"
echo "   URL:      http://localhost:8000/mechanic/dashboard"
echo ""
echo "────────────────────────────────────────────────────────────"
echo ""
echo "Next Steps:"
echo "  1. Start server: php artisan serve"
echo "  2. Visit: http://localhost:8000"
echo "  3. Login with one of the test accounts above"
echo ""
