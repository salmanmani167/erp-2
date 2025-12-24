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
        if (Schema::hasTable('checklists')) {
            return;
        }
        Schema::create('checklists', function (Blueprint $table) {
            $table->comment('[truncate]');
            $table->integer('checklist_id', true);
            $table->integer('checklist_position')->index('checklist_position');
            $table->dateTime('checklist_created');
            $table->dateTime('checklist_updated');
            $table->integer('checklist_creatorid')->index('checklist_creatorid');
            $table->integer('checklist_clientid')->nullable()->index('checklist_clientid');
            $table->text('checklist_text');
            $table->string('checklist_status', 250)->default('pending')->index('checklist_status')->comment('pending | completed');
            $table->string('checklistresource_type', 50)->index('checklistresource_type');
            $table->integer('checklistresource_id')->index('checklistresource_id');
            $table->text('checklist_mapping_type')->nullable();
            $table->integer('checklist_mapping_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checklists');
    }
};
