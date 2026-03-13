<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->string('reminder_type'); // service-due, inspection, payment, follow-up
            $table->dateTime('scheduled_date');
            $table->dateTime('sent_at')->nullable();
            $table->string('status')->default('pending'); // pending, sent, failed
            $table->text('message')->nullable();
            $table->string('notification_method')->default('email'); // email, sms, both
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
