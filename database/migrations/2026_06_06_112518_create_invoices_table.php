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
        Schema::create('invoices', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
    $table->string('invoice_number');
    $table->string('from_name');
    $table->text('from_address')->nullable();
    $table->string('from_email')->nullable();
    $table->string('from_phone')->nullable();
    $table->string('from_tax')->nullable();
    $table->string('from_website')->nullable();
    $table->string('client_name');
    $table->text('client_address')->nullable();
    $table->string('client_email')->nullable();
    $table->string('client_phone')->nullable();
    $table->date('invoice_date');
    $table->date('due_date')->nullable();
    $table->string('currency', 10)->default('PKR');
    $table->json('items');               // [{desc, qty, rate, amount}]
    $table->decimal('subtotal', 12, 2)->default(0);
    $table->decimal('discount_pct', 5, 2)->default(0);
    $table->decimal('tax_pct', 5, 2)->default(0);
    $table->decimal('shipping', 10, 2)->default(0);
    $table->decimal('total', 12, 2)->default(0);
    $table->text('bank_details')->nullable();
    $table->text('notes')->nullable();
    $table->string('payment_terms')->nullable();
    $table->string('logo_path')->nullable();
    $table->string('theme', 20)->default('classic');
    $table->string('accent_color', 10)->default('#111111');
    $table->enum('status', ['draft','sent','paid','overdue'])->default('draft');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
