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
        if (Schema::hasTable('leads_sources')) {
            return;
        }
        Schema::create('leads_sources', function (Blueprint $table) {
            $table->comment('[truncate]');
            $table->integer('leadsources_id', true);
            $table->dateTime('leadsources_created');
            $table->dateTime('leadsources_updated');
            $table->integer('leadsources_creatorid');
            $table->string('leadsources_title', 200)->comment('[do not truncate] - good to have example sources like google');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads_sources');
    }
};
