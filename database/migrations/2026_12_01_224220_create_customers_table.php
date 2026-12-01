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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->foreignId('marketing_id')->constrained('marketings')->restrictOnDelete();
            $table->string('price_tier', 30)->default('retail'); // distributor, agen, retail, lapak_pasar, khusus
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('price_tier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
