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
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('reference_number')->unique();
            $table->string('duration'); // 15 Minutes or 45 Minutes
            $table->string('personnel'); // Karel Zeman, Sofia Rahman, etc.
            $table->date('meeting_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('timezone'); // Asia/Dubai, Europe/Berlin, America/New_York
            $table->string('timezone_display'); // Asia / Dubai, Europe / Berlin, etc.
            
            // User details
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('country_code');
            $table->string('phone_number');
            $table->string('job_position');
            $table->text('agenda')->nullable();
            
            // Status
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])->default('pending');
            
            // Meeting details
            $table->string('meeting_link')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for better performance
            $table->index(['meeting_date', 'start_time']);
            $table->index('status');
            $table->index('reference_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};