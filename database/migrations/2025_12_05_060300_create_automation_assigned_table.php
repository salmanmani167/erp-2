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
        if (Schema::hasTable('automation_assigned')) {
            return;
        }
        Schema::create('automation_assigned', function (Blueprint $table) {
            $table->integer('automationassigned_id', true);
            $table->dateTime('automationassigned_created')->nullable();
            $table->integer('automationassigned_updated')->nullable();
            $table->integer('automationassigned_userid')->nullable()->index('automationassigned_userid');
            $table->string('automationassigned_resource_type', 150)->nullable()->index('automationassigned_resource_type')->comment('estimate|product_task');
            $table->integer('automationassigned_resource_id')->nullable()->index('automationassigned_resource_id')->comment('use ID 0, for system default users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('automation_assigned');
    }
};
