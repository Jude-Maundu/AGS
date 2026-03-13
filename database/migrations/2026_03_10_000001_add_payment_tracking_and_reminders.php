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
        // Add initiated_by to payments table
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'initiated_by')) {
                $table->foreignId('initiated_by')->nullable()->after('recorded_by')
                    ->constrained('users')->nullOnDelete()
                    ->comment('User who initiated the payment prompt');
            }
        });

        // Create payment_reminders table
        Schema::create('payment_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('sent_by')->constrained('users')->cascadeOnDelete();
            $table->string('notification_type'); // sms, email, both
            $table->string('status')->default('sent'); // sent, failed, read
            $table->string('phone')->nullable()->comment('Customer phone for SMS');
            $table->string('email')->nullable()->comment('Customer email');
            $table->text('message')->nullable();
            $table->dateTime('sent_at');
            $table->dateTime('read_at')->nullable();
            $table->string('failure_reason')->nullable();
            $table->integer('retry_count')->default(0);
            $table->dateTime('last_retry_at')->nullable();
            $table->timestamps();

            $table->index('invoice_id');
            $table->index('customer_id');
            $table->index('sent_by');
            $table->index('status');
            $table->index('sent_at');
        });

        // Create payment_reminder_logs table for audit trail
        Schema::create('payment_reminder_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_reminder_id')->constrained('payment_reminders')->cascadeOnDelete();
            $table->string('action'); // sent, failed, read, clicked
            $table->string('details')->nullable();
            $table->timestamp('created_at');

            $table->index('payment_reminder_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_reminder_logs');
        Schema::dropIfExists('payment_reminders');
        
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'initiated_by')) {
                $table->dropForeign(['initiated_by']);
                $table->dropColumn('initiated_by');
            }
        });
    }
};
