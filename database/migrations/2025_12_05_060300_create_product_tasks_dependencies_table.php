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
        if (Schema::hasTable('product_tasks_dependencies')) {
            return;
        }
        Schema::create('product_tasks_dependencies', function (Blueprint $table) {
            $table->integer('product_task_dependency_id', true);
            $table->date('product_task_dependency_created');
            $table->date('product_task_dependency_updated');
            $table->integer('product_task_dependency_taskid')->nullable()->index('product_task_dependency_taskid');
            $table->integer('product_task_dependency_blockerid')->nullable()->index('product_task_dependency_blockerid');
            $table->string('product_task_dependency_type', 100)->nullable()->index('product_task_dependency_type')->comment('cannot_complete|cannot_start');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_tasks_dependencies');
    }
};
