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
        if (Schema::hasTable('l')) {
            return;
        }
        Schema::create('l', function (Blueprint $table) {
            $table->integer('lead_id');
            $table->string('hash', 65)->nullable();
            $table->string('name', 191);
            $table->string('title', 100)->nullable();
            $table->string('company', 191)->nullable();
            $table->mediumText('description')->nullable();
            $table->integer('country')->default(0);
            $table->string('zip', 15)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 50)->nullable();
            $table->string('address', 100)->nullable();
            $table->integer('assigned')->default(0);
            $table->dateTime('dateadded');
            $table->integer('from_form_id')->default(0);
            $table->integer('status');
            $table->integer('source');
            $table->dateTime('lastcontact')->nullable();
            $table->date('dateassigned')->nullable();
            $table->dateTime('last_status_change')->nullable();
            $table->integer('addedfrom');
            $table->string('email', 100)->nullable();
            $table->string('website', 150)->nullable();
            $table->integer('leadorder')->nullable()->default(1);
            $table->string('phonenumber', 50)->nullable();
            $table->dateTime('date_converted')->nullable();
            $table->boolean('lost')->default(false);
            $table->integer('junk')->default(0);
            $table->integer('last_lead_status')->default(0);
            $table->boolean('is_imported_from_email_integration')->default(false);
            $table->string('email_integration_uid', 30)->nullable();
            $table->boolean('is_public')->default(false);
            $table->string('default_language', 40)->nullable();
            $table->integer('client_id')->default(0);
            $table->decimal('lead_value', 15)->nullable();
            $table->integer('ma_unsubscribed')->default(0);
            $table->integer('from_ma_form_id')->default(0);
            $table->integer('ma_point')->default(0);
            $table->dateTime('due_datetime')->nullable();
            $table->dateTime('reminder_datetime')->nullable();
            $table->text('reminder_note')->nullable();
            $table->dateTime('rem_start_datetime')->nullable();
            $table->dateTime('rem_end_datetime')->nullable();
            $table->string('is_recuring_type', 158)->nullable();
            $table->integer('rem_is_recurring')->default(0);
            $table->string('rem_recurring_status', 150)->nullable();
            $table->integer('due_notified')->default(0);
            $table->string('service', 122)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('l');
    }
};
