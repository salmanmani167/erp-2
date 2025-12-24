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
        if (Schema::hasTable('leads_assigned')) {
            return;
        }
        Schema::create('leads_assigned', function (Blueprint $table) {
            $table->comment('[truncate]');
            $table->integer('leadsassigned_id', true);
            $table->integer('leadsassigned_leadid')->nullable()->index('leadsassigned_leadid');
            $table->integer('leadsassigned_userid')->nullable()->index('leadsassigned_userid');
            $table->dateTime('leadsassigned_created');
            $table->dateTime('leadsassigned_updated');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads_assigned');
    }
};
