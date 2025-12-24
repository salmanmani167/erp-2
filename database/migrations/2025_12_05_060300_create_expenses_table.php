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
        if (Schema::hasTable('expenses')) {
            return;
        }
        Schema::create('expenses', function (Blueprint $table) {
            $table->comment('[truncate]');
            $table->integer('expense_id', true);
            $table->string('expense_importid', 100)->nullable();
            $table->date('expense_created')->nullable();
            $table->date('expense_updated')->nullable();
            $table->date('expense_date')->nullable();
            $table->integer('expense_clientid')->nullable()->index('expense_clientid');
            $table->integer('expense_projectid')->nullable()->index('expense_projectid');
            $table->integer('expense_creatorid')->index('expense_creatorid');
            $table->integer('expense_categoryid')->default(7);
            $table->decimal('expense_amount', 10);
            $table->text('expense_description')->nullable();
            $table->text('expense_type')->nullable()->comment('business|client');
            $table->string('expense_billable', 30)->nullable()->default('not_billable')->index('expense_billable')->comment('billable | not_billable');
            $table->string('expense_billing_status', 30)->nullable()->default('not_invoiced')->index('expense_billing_status')->comment('invoiced | not_invoiced');
            $table->integer('expense_billable_invoiceid')->nullable()->index('expense_billable_invoiceid')->comment('id of the invoice that it has been billed to');
            $table->string('expense_recurring', 5)->nullable()->default('no')->comment('yes|no');
            $table->integer('expense_recurring_duration')->nullable()->comment('e.g. 20 (for 20 days)');
            $table->string('expense_recurring_period', 30)->nullable()->comment('day | week | month | year');
            $table->integer('expense_recurring_cycles')->nullable()->comment('0 for infinity');
            $table->integer('expense_recurring_cycles_counter')->nullable()->default(0)->comment('number of times it has been renewed');
            $table->dateTime('expense_recurring_last')->nullable()->comment('date when it was last renewed');
            $table->dateTime('expense_recurring_next')->nullable()->comment('date when it will next be renewed');
            $table->string('expense_recurring_child', 5)->nullable()->default('no')->comment('yes|no');
            $table->integer('expense_recurring_parent_id')->nullable()->comment('if it was generated from a recurring invoice, the id of parent expense');
            $table->string('expense_cron_status', 20)->nullable()->default('none')->comment('none|processing|completed|error  (used to prevent collisions when recurring invoiced)');
            $table->text('expenseresource_type')->nullable()->comment('optional references');
            $table->integer('expenseresource_id')->nullable();
            $table->text('expense_mapping_type')->nullable();
            $table->integer('expense_mapping_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
