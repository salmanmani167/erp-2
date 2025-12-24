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
        if (Schema::hasTable('category_users')) {
            return;
        }
        Schema::create('category_users', function (Blueprint $table) {
            $table->integer('categoryuser_id', true);
            $table->integer('categoryuser_categoryid');
            $table->integer('categoryuser_userid');
            $table->dateTime('categoryuser_created');
            $table->dateTime('categoryuser_updated');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_users');
    }
};
