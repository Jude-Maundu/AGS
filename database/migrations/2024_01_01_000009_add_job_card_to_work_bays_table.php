<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_bays', function (Blueprint $table) {
            $table->foreign('current_job_card_id')->references('id')->on('job_cards')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('work_bays', function (Blueprint $table) {
            $table->dropForeign(['current_job_card_id']);
        });
    }
};
