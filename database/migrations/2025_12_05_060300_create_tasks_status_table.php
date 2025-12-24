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
        if (Schema::hasTable('tasks_status')) {
            return;
        }
        Schema::create('tasks_status', function (Blueprint $table) {
            $table->comment('[do not truncate]  expected to have 2 system default statuses (ID: 1 & 2) \'new\' & \'converted\' statuses ');
            $table->integer('taskstatus_id', true);
            $table->dateTime('taskstatus_created')->nullable();
            $table->integer('taskstatus_creatorid')->nullable()->index('taskstatus_creatorid');
            $table->dateTime('taskstatus_updated')->nullable();
            $table->string('taskstatus_title', 200);
            $table->integer('taskstatus_position')->index('taskstatus_position');
            $table->string('taskstatus_color', 100)->default('default')->comment('default|primary|success|info|warning|danger|lime|brown');
            $table->string('taskstatus_system_default', 10)->default('no')->index('taskstatus_system_default')->comment('yes | no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks_status');
    }
};
