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
            $table->string('invoice_number', 50)->unique();
            $table->string('reference_no', 50)->nullable();
            $table->date('invoice_date');
            $table->date('due_date')->nullable();

            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('marketing_id')->constrained('marketings')->restrictOnDelete();
            $table->string('payment_type', 20)->default('tempo'); // cash, tempo

            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount_total', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->decimal('return_total', 15, 2)->default(0);
            $table->decimal('net_total', 15, 2)->default(0);
            $table->decimal('paid_total', 15, 2)->default(0);
            $table->decimal('remaining_balance', 15, 2)->default(0);

            $table->string('payment_status', 20)->default('unpaid'); // unpaid, partial, paid
            $table->timestamp('paid_at')->nullable();

            $table->decimal('commission_percent', 5, 2)->default(0);
            $table->decimal('commission_amount', 15, 2)->default(0);

            $table->text('notes')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['invoice_date', 'due_date']);
            $table->index('payment_status');
            $table->index('paid_at');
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
