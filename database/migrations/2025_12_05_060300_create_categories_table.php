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
        if (Schema::hasTable('categories')) {
            return;
        }
        Schema::create('categories', function (Blueprint $table) {
            $table->comment('[do not truncate][system defaults] - 1=project,2=client,3lead,4=invoice,5=estimate,6=contract,7=expense,8=item,9=ticket, 10=knowledgebase, 11=proposa, -1=cannedl');
            $table->integer('category_id', true)->comment('[do not truncate] - only delete where category_system_default = no');
            $table->string('category_uniqueid', 100);
            $table->dateTime('category_created')->nullable();
            $table->dateTime('category_updated')->nullable();
            $table->integer('category_creatorid')->nullable()->index('category_creatorid');
            $table->string('category_name', 150)->nullable();
            $table->string('category_description', 150)->nullable()->comment('optional (mainly used by knowledge base)');
            $table->string('category_system_default', 20)->nullable()->default('no')->comment('yes | no (system default cannot be deleted)');
            $table->string('category_visibility', 20)->nullable()->default('everyone')->comment('everyone | team | client (mainly used by knowledge base)');
            $table->string('category_icon', 100)->nullable()->default('sl-icon-docs')->comment('optional (mainly used by knowledge base)');
            $table->string('category_type', 50)->index('category_type')->comment('project | client | contract | expense | invoice | lead | ticket | item| estimate | knowledgebase');
            $table->string('category_slug', 250);
            $table->integer('category_meta_1')->nullable()->comment('optional custom data');
            $table->dateTime('category_meta_2')->nullable()->comment('optional custom data');
            $table->dateTime('category_meta_3')->nullable()->comment('optional custom data');
            $table->text('category_meta_4')->nullable()->comment('optional custom data');
            $table->text('category_meta_5')->nullable()->comment('optional custom data');
            $table->text('category_meta_6')->nullable()->comment('optional custom data');
            $table->text('category_meta_7')->nullable()->comment('optional custom data');
            $table->text('category_meta_8')->nullable()->comment('optional custom data');
            $table->text('category_meta_9')->nullable()->comment('optional custom data');
            $table->text('category_meta_10')->nullable()->comment('optional custom data');
            $table->text('category_meta_11')->nullable()->comment('optional custom data');
            $table->text('category_meta_12')->nullable()->comment('optional custom data');
            $table->text('category_meta_13')->nullable()->comment('optional custom data');
            $table->text('category_meta_14')->nullable()->comment('optional custom data');
            $table->text('category_meta_15')->nullable()->comment('optional custom data');
            $table->text('category_meta_16')->nullable()->comment('optional custom data');
            $table->text('category_meta_17')->nullable()->comment('optional custom data');
            $table->text('category_meta_18')->nullable()->comment('optional custom data');
            $table->text('category_meta_19')->nullable()->comment('optional custom data');
            $table->text('category_meta_20')->nullable()->comment('optional custom data');
            $table->timestamp('category_meta_22')->nullable()->comment('optional custom data');
            $table->timestamp('category_meta_21')->nullable();
            $table->integer('category_meta_23')->nullable()->default(0);
            $table->integer('category_meta_24')->nullable()->default(0);
            $table->integer('category_meta_25')->nullable()->default(0);
            $table->integer('category_meta_26')->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
