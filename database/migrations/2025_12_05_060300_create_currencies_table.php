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
        if (Schema::hasTable('currencies')) {
            return;
        }
        Schema::create('currencies', function (Blueprint $table) {
            $table->integer('currency_id', true);
            $table->dateTime('currency_created');
            $table->dateTime('currency_update');
            $table->string('currency_code', 50);
            $table->string('currency_decimal_separator', 50);
            $table->string('currency_thousands_separator', 50);
            $table->string('currency_symbol', 50);
            $table->string('currency_symbol_position', 50)->comment('left|right');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
