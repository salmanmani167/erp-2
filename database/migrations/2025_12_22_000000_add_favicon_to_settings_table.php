<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('settings_system_favicon_name', 40)->nullable()->default('favicon.ico');
            $table->string('settings_system_favicon_versioning', 40)->nullable()->default('1')->comment('used to refresh favicon when updated');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('settings_system_favicon_name');
            $table->dropColumn('settings_system_favicon_versioning');
        });
    }
};
