<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('short_links', function (Blueprint $table) {
            $table->id();
            $table->string('original_url', 2048);
            $table->string('slug', 100)->unique();
            $table->string('title', 200)->nullable();
            $table->unsignedBigInteger('clicks')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->string('password', 100)->nullable();
            $table->string('created_ip', 45)->nullable(); // NEW: Track creator
            $table->boolean('is_banned')->default(false); // NEW: Admin kill switch
            $table->timestamps();
            
            $table->index('created_ip'); // For finding spammers
            $table->index('expires_at'); // For cleanup cron
            $table->index('is_banned');  // For filtering
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('short_links');
    }
};