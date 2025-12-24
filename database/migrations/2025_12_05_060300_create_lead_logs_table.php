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
        if (Schema::hasTable('lead_logs')) {
            return;
        }
        Schema::create('lead_logs', function (Blueprint $table) {
            $table->integer('lead_log_id', true);
            $table->dateTime('lead_log_created');
            $table->dateTime('lead_log_updated');
            $table->text('lead_log_uniqueid');
            $table->integer('lead_log_creatorid');
            $table->integer('lead_log_leadid');
            $table->text('lead_log_text');
            $table->string('lead_log_type', 20)->default('general')->comment('call|meetings|email|general');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_logs');
    }
};
