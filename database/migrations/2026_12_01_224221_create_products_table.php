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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->text('description')->nullable();

            $table->string('unit_ball', 20)->default('BALL');
            $table->string('unit_pack', 20)->default('PACK');
            $table->string('unit_pcs', 20)->default('PCS');
            $table->unsignedInteger('pack_per_ball')->default(1);
            $table->unsignedInteger('pcs_per_pack')->default(1);

            $table->decimal('stock_in_ball', 12, 4)->default(0);

            $table->decimal('price_distributor', 15, 2)->default(0);
            $table->decimal('price_agen', 15, 2)->default(0);
            $table->decimal('price_retail', 15, 2)->default(0);
            $table->decimal('price_lapak_pasar', 15, 2)->default(0);
            $table->decimal('price_khusus', 15, 2)->default(0);

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
