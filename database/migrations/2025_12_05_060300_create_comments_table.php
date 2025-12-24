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
        if (Schema::hasTable('comments')) {
            return;
        }
        Schema::create('comments', function (Blueprint $table) {
            $table->comment('[truncate]');
            $table->integer('comment_id', true);
            $table->dateTime('comment_created')->nullable();
            $table->dateTime('comment_updated')->nullable();
            $table->integer('comment_creatorid')->index('comment_creatorid');
            $table->integer('comment_clientid')->nullable()->index('comment_clientid')->comment('required for client type resources');
            $table->text('comment_text');
            $table->string('comment_client_status', 20)->nullable()->default('unread')->comment('read|unread');
            $table->string('comment_team_status', 20)->nullable()->default('unread')->comment('read|unread');
            $table->string('commentresource_type', 50)->index('commentresource_type')->comment('[polymorph] project | ticket | task | lead');
            $table->integer('commentresource_id')->index('commentresource_id')->comment('[polymorph] e.g project_id');
            $table->text('comment_mapping_type')->nullable();
            $table->integer('comment_mapping_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
