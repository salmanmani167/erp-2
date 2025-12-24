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
        if (Schema::hasTable('timelines')) {
            return;
        }
        Schema::create('timelines', function (Blueprint $table) {
            $table->comment('[truncate]');
            $table->integer('timeline_id', true);
            $table->integer('timeline_eventid')->index('timeline_eventid');
            $table->string('timeline_resourcetype', 50)->nullable()->index('timeline_resourcetype')->comment('invoices | projects | estimates | etc');
            $table->integer('timeline_resourceid')->nullable()->index('timeline_resourceid')->comment('the id of the item affected');
            $table->text('timeline_mapping_type')->nullable();
            $table->integer('timeline_mapping_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timelines');
    }
};
