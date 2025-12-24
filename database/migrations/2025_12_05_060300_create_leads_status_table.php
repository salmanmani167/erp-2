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
        if (Schema::hasTable('leads_status')) {
            return;
        }
        Schema::create('leads_status', function (Blueprint $table) {
            $table->comment('[do not truncate]  expected to have 2 system default statuses (ID: 1 & 2) \'new\' & \'converted\' statuses ');
            $table->integer('leadstatus_id', true);
            $table->dateTime('leadstatus_created')->nullable();
            $table->integer('leadstatus_creatorid')->nullable();
            $table->dateTime('leadstatus_updated')->nullable();
            $table->string('leadstatus_title', 200);
            $table->integer('leadstatus_position');
            $table->string('leadstatus_color', 100)->default('default')->comment('default|primary|success|info|warning|danger|lime|brown');
            $table->string('leadstatus_system_default', 10)->default('no')->comment('yes | no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads_status');
    }
};
