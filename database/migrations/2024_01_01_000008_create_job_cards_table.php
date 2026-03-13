<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_cards', function (Blueprint $table) {
            $table->id();
            $table->string('job_number')->unique();
            $table->foreignId('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->foreignId('technician_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('work_bay_id')->nullable()->constrained('work_bays')->onDelete('set null');
            $table->foreignId('service_advisor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('customer_complaint')->nullable();
            $table->text('technician_notes')->nullable();
            $table->text('internal_notes')->nullable();
            $table->text('diagnosis')->nullable();
            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();
            $table->decimal('total_hours', 8, 2)->nullable();
            $table->string('status')->default('open'); // open, in-progress, waiting-parts, quality-check, completed
            $table->foreignId('quality_check_by')->nullable()->constrained('users')->onDelete('set null');
            $table->dateTime('quality_check_time')->nullable();
            $table->text('quality_check_notes')->nullable();
            $table->string('quality_check_status')->nullable(); // passed, failed, pending
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_cards');
    }
};
