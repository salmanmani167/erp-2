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
        if (Schema::hasTable('tasks_priority')) {
            return;
        }
        Schema::create('tasks_priority', function (Blueprint $table) {
            $table->comment('[do not truncate]  expected to have 2 system default statuses (ID: 1 & 2) \'new\' & \'converted\' statuses ');
            $table->integer('taskpriority_id', true);
            $table->dateTime('taskpriority_created')->nullable();
            $table->integer('taskpriority_creatorid')->nullable()->index('taskpriority_creatorid');
            $table->dateTime('taskpriority_updated')->nullable();
            $table->string('taskpriority_title', 200);
            $table->integer('taskpriority_position')->index('taskpriority_position');
            $table->string('taskpriority_color', 100)->default('default')->comment('default|primary|success|info|warning|danger|lime|brown');
            $table->string('taskpriority_system_default', 10)->default('no')->index('taskpriority_system_default')->comment('yes | no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks_priority');
    }
};
