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
        if (Schema::hasTable('ticket_replies')) {
            return;
        }
        Schema::create('ticket_replies', function (Blueprint $table) {
            $table->comment('[truncate]');
            $table->integer('ticketreply_id', true);
            $table->dateTime('ticketreply_created');
            $table->dateTime('ticketreply_updated');
            $table->integer('ticketreply_creatorid')->index('ticketreply_creatorid');
            $table->integer('ticketreply_clientid')->nullable()->index('ticketreply_clientid');
            $table->integer('ticketreply_ticketid')->index('ticketreply_ticketid');
            $table->text('ticketreply_text');
            $table->string('ticketreply_source', 10)->default('web')->comment('web|email');
            $table->text('ticketreply_imap_sender_email_id')->comment('for ticket replies created via email');
            $table->string('ticketreply_type', 10)->default('reply')->comment('reply|not');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_replies');
    }
};
