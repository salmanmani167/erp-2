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
        if (Schema::hasTable('projects_assigned')) {
            return;
        }
        Schema::create('projects_assigned', function (Blueprint $table) {
            $table->comment('[truncate]');
            $table->integer('projectsassigned_id', true)->comment('[truncate]');
            $table->integer('projectsassigned_projectid')->nullable()->index('projectsassigned_projectid');
            $table->integer('projectsassigned_userid')->nullable()->index('projectsassigned_userid');
            $table->dateTime('projectsassigned_created')->nullable();
            $table->dateTime('projectsassigned_updated')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects_assigned');
    }
};
