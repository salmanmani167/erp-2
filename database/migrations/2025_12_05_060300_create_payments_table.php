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
        if (Schema::hasTable('payments')) {
            return;
        }
        Schema::create('payments', function (Blueprint $table) {
            $table->comment('[truncate]');
            $table->integer('payment_id', true)->comment('[truncate]');
            $table->dateTime('payment_created')->nullable();
            $table->dateTime('payment_updated')->nullable();
            $table->integer('payment_creatorid')->nullable()->index('payment_creatorid')->comment('\'0\' for system');
            $table->date('payment_date')->nullable();
            $table->integer('payment_invoiceid')->nullable()->index('payment_invoiceid')->comment('invoice id');
            $table->integer('payment_subscriptionid')->nullable()->index('payment_subscriptionid')->comment('subscription id');
            $table->integer('payment_clientid')->nullable()->index('payment_clientid');
            $table->integer('payment_projectid')->nullable()->index('payment_projectid');
            $table->decimal('payment_amount', 10);
            $table->string('payment_transaction_id', 100)->nullable();
            $table->string('payment_gateway', 100)->nullable()->index('payment_gateway')->comment('paypal | stripe | cash | bank');
            $table->text('payment_notes')->nullable();
            $table->string('payment_type', 50)->nullable()->default('invoice')->comment('invoice|subscription');
            $table->text('paymentresource_type')->nullable()->comment('optional references');
            $table->integer('paymentresource_id')->nullable();
            $table->text('payment_mapping_type')->nullable();
            $table->integer('payment_mapping_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
