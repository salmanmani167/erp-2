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
        if (Schema::hasTable('notes')) {
            return;
        }
        Schema::create('notes', function (Blueprint $table) {
            $table->comment('[truncate]. Notes are always private to the user who created them. They are never visible to anyone else');
            $table->integer('note_id', true);
            $table->dateTime('note_created')->nullable()->comment('always now()');
            $table->dateTime('note_updated')->nullable();
            $table->integer('note_creatorid')->nullable()->index('note_creatorid');
            $table->string('note_title', 250)->nullable();
            $table->longText('note_description')->nullable();
            $table->string('note_visibility', 30)->nullable()->default('public')->comment('private|public');
            $table->string('noteresource_type', 50)->nullable()->index('noteresource_type')->comment('[polymorph] client | project | user | lead');
            $table->integer('noteresource_id')->nullable()->index('noteresource_id')->comment('[polymorph] e.g project_id');
            $table->text('note_mapping_type')->nullable();
            $table->integer('note_mapping_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
