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
        Schema::create('mpesa_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('phone_number');
            $table->decimal('amount', 12, 2);
            $table->string('checkout_request_id')->unique();
            $table->string('request_id')->nullable();
            $table->string('status')->default('pending'); // pending, completed, failed, expired
            $table->string('mpesa_code')->nullable(); // M-Pesa transaction code when completed
            $table->string('result_description')->nullable();
            $table->integer('result_code')->nullable();
            $table->json('api_response')->nullable(); // Store full API response for debugging
            $table->dateTime('expires_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mpesa_transactions');
    }
};
