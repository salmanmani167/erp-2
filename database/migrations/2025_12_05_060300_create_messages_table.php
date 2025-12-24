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
        if (Schema::hasTable('messages')) {
            return;
        }
        Schema::create('messages', function (Blueprint $table) {
            $table->integer('message_id', true);
            $table->string('message_unique_id', 100);
            $table->dateTime('message_created');
            $table->dateTime('message_updated');
            $table->integer('message_timestamp');
            $table->integer('message_creatorid')->index('message_creatorid');
            $table->string('message_source', 150)->index('message_source')->comment('sender unique id');
            $table->string('message_target', 150)->index('message_target')->comment('receivers unique id');
            $table->string('message_creator_uniqueid', 150)->nullable()->index('message_creator_uniqueid');
            $table->string('message_target_uniqueid', 150)->nullable()->index('message_target_uniqueid');
            $table->text('message_text')->nullable();
            $table->string('message_file_name', 250)->nullable();
            $table->string('message_file_directory', 150)->nullable();
            $table->string('message_file_thumb_name', 150)->nullable();
            $table->string('message_file_type', 50)->nullable()->comment('file | image');
            $table->string('message_type', 150)->nullable()->default('file')->index('message_type')->comment('text | file');
            $table->string('message_status', 150)->nullable()->default('unread')->index('message_status')->comment('read | unread');
            $table->text('message_mapping_type')->nullable();
            $table->integer('message_mapping_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
