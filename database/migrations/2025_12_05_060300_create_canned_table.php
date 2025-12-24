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
        if (Schema::hasTable('canned')) {
            return;
        }
        Schema::create('canned', function (Blueprint $table) {
            $table->integer('canned_id', true);
            $table->dateTime('canned_created');
            $table->dateTime('canned_updated');
            $table->integer('canned_creatorid')->nullable()->index('canned_creatorid');
            $table->integer('canned_categoryid')->nullable()->index('canned_categoryid');
            $table->string('canned_title', 250)->nullable();
            $table->text('canned_message')->nullable();
            $table->string('canned_visibility', 20)->nullable()->default('public')->index('canned_visibility')->comment('public|private');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('canned');
    }
};
