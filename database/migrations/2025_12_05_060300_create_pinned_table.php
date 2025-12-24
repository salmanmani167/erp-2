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
        if (Schema::hasTable('pinned')) {
            return;
        }
        Schema::create('pinned', function (Blueprint $table) {
            $table->integer('pinned_id', true);
            $table->integer('pinned_created');
            $table->integer('pinned_updated');
            $table->integer('pinned_userid')->nullable()->index('pinned_userid');
            $table->string('pinned_status', 50)->nullable()->default('pinned')->index('pinned_status')->comment('just pinned, does not have other value');
            $table->string('pinnedresource_type', 50)->nullable()->index('pinnedresource_type')->comment('[polymorph] project | ticket | task | lead');
            $table->integer('pinnedresource_id')->nullable()->index('pinnedresource_id')->comment('[polymorph] e.g project_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pinned');
    }
};
