<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_card_id')->constrained('job_cards')->onDelete('cascade');
            $table->foreignId('inspector_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('inspection_type'); // pre-service, post-service, quality-control
            $table->json('exterior_condition')->nullable();
            $table->json('interior_condition')->nullable();
            $table->json('tires_condition')->nullable();
            $table->json('fluids_level')->nullable();
            $table->json('lights_check')->nullable();
            $table->json('brakes_check')->nullable();
            $table->json('photos')->nullable();
            $table->boolean('customer_present')->default(false);
            $table->string('customer_signature')->nullable();
            $table->string('inspector_signature')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};
