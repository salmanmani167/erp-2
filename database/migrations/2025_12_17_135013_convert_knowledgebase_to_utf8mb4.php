<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Convert knowledgebase table to utf8mb4 to support emoji characters
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE knowledgebase CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE knowledgebase CONVERT TO CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci');
    }
};
