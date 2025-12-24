<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add is_internal column to projects table
     * Only one project can be marked as internal at a time
     */
    public function up(): void
    {
        if (Schema::hasColumn('projects', 'project_is_internal')) {
            return;
        }
        Schema::table('projects', function (Blueprint $table) {
            $table->tinyInteger('project_is_internal')->default(0)->after('project_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('project_is_internal');
        });
    }
};
