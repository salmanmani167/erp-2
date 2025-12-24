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
        if (Schema::hasTable('tasks_assigned')) {
            return;
        }
        Schema::create('tasks_assigned', function (Blueprint $table) {
            $table->comment('[truncate]');
            $table->integer('tasksassigned_id', true)->comment('[truncate]');
            $table->integer('tasksassigned_taskid')->index('tasksassigned_taskid');
            $table->integer('tasksassigned_userid')->nullable()->index('tasksassigned_userid');
            $table->dateTime('tasksassigned_created')->nullable();
            $table->dateTime('tasksassigned_updated')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks_assigned');
    }
};
