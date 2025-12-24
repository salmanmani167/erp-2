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
        if (Schema::hasTable('tasks_dependencies')) {
            return;
        }
        Schema::create('tasks_dependencies', function (Blueprint $table) {
            $table->integer('tasksdependency_id', true);
            $table->integer('tasksdependency_created');
            $table->integer('tasksdependency_updated');
            $table->integer('tasksdependency_creatorid')->nullable()->index('tasksdependency_creatorid');
            $table->integer('tasksdependency_projectid')->nullable()->index('tasksdependency_projectid');
            $table->integer('tasksdependency_clientid')->nullable()->index('tasksdependency_clientid');
            $table->integer('tasksdependency_taskid')->nullable()->index('tasksdependency_taskid');
            $table->integer('tasksdependency_blockerid')->nullable()->index('tasksdependency_blockerid');
            $table->string('tasksdependency_type', 100)->nullable()->index('tasksdependency_type')->comment('cannot_complete|cannot_start');
            $table->string('tasksdependency_status', 100)->nullable()->default('active')->comment('active|fulfilled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks_dependencies');
    }
};
