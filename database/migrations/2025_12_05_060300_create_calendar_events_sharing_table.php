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
        if (Schema::hasTable('calendar_events_sharing')) {
            return;
        }
        Schema::create('calendar_events_sharing', function (Blueprint $table) {
            $table->comment('[truncate]');
            $table->integer('calendarsharing_id', true)->comment('[truncate]');
            $table->dateTime('calendarsharing_created')->nullable();
            $table->dateTime('calendarsharing_updated')->nullable();
            $table->integer('calendarsharing_eventid')->index('calendarassigned_eventid');
            $table->integer('calendarsharing_userid')->nullable()->index('calendarassigned_userid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calendar_events_sharing');
    }
};
