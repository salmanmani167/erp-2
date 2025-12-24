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
        if (Schema::hasTable('starred')) {
            return;
        }
        Schema::create('starred', function (Blueprint $table) {
            $table->integer('starred_id', true);
            $table->dateTime('starred_created');
            $table->dateTime('starred_updated');
            $table->text('starred_uniqueid')->nullable();
            $table->integer('starred_userid')->nullable();
            $table->text('starred_resource_type')->nullable()->comment('e.g. project-comments|notes');
            $table->integer('starred_resource_id')->nullable()->comment('e.g. project id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('starred');
    }
};
