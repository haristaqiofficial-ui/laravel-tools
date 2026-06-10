<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('short_links', function (Blueprint $table) {
            $table->string('created_ip', 45)->nullable()->after('password');
            $table->boolean('is_banned')->default(false)->after('created_ip');
            
            $table->index('created_ip');
            $table->index('expires_at');
            $table->index('is_banned');
        });
    }

    public function down(): void
    {
        Schema::table('short_links', function (Blueprint $table) {
            $table->dropColumn(['created_ip', 'is_banned']);
        });
    }
};