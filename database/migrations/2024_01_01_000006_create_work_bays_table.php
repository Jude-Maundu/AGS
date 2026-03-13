<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_bays', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('bay_number');
            $table->string('type'); // mechanical, body, paint, diagnostic
            $table->integer('capacity')->default(1);
            $table->boolean('is_active')->default(true);
            $table->foreignId('current_vehicle_id')->nullable()->constrained('vehicles')->onDelete('set null');
            $table->unsignedBigInteger('current_job_card_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_bays');
    }
};
