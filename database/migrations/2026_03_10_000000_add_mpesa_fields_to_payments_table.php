<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Add M-Pesa specific columns
            if (!Schema::hasColumn('payments', 'checkout_request_id')) {
                $table->string('checkout_request_id')->nullable()->comment('M-Pesa STK Push Checkout Request ID');
            }
            
            if (!Schema::hasColumn('payments', 'merchant_request_id')) {
                $table->string('merchant_request_id')->nullable()->comment('M-Pesa Merchant Request ID');
            }
            
            if (!Schema::hasColumn('payments', 'mpesa_phone')) {
                $table->string('mpesa_phone')->nullable()->comment('Phone number used for M-Pesa payment');
            }
            
            if (!Schema::hasColumn('payments', 'recorded_by')) {
                $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete()->comment('User who recorded the payment');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'checkout_request_id')) {
                $table->dropColumn('checkout_request_id');
            }
            if (Schema::hasColumn('payments', 'merchant_request_id')) {
                $table->dropColumn('merchant_request_id');
            }
            if (Schema::hasColumn('payments', 'mpesa_phone')) {
                $table->dropColumn('mpesa_phone');
            }
            if (Schema::hasColumn('payments', 'recorded_by')) {
                $table->dropForeign(['recorded_by']);
                $table->dropColumn('recorded_by');
            }
        });
    }
};
