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
        if (Schema::hasTable('projects_manager')) {
            return;
        }
        Schema::create('projects_manager', function (Blueprint $table) {
            $table->comment('[truncate]');
            $table->integer('projectsmanager_id', true);
            $table->dateTime('projectsmanager_created');
            $table->dateTime('projectsmanager_updated');
            $table->integer('projectsmanager_projectid')->nullable()->index('projectsmanager_projectid');
            $table->integer('projectsmanager_userid')->index('projectsmanager_userid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects_manager');
    }
};
