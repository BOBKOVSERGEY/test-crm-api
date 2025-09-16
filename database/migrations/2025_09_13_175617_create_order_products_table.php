<?php

use App\Enums\Product\Unit;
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
        Schema::create('order_products', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('order_id')
                ->index()
                ->constrained('orders')
                ->cascadeOnDelete();
            $table->string('name');
            $table->integer('quantity');
            $table->string('unit')->default(Unit::Pieces);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_products');
    }
};
