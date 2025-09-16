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
        Schema::create('customers', static function (Blueprint $table) {
            $table->ulid('id')
                ->primary();
            $table->string('fullname');
            $table->string('phone')
                ->index();
            $table->string('email')
                ->nullable();
            $table->string('inn')
                ->nullable();
            $table->string('company')
                ->nullable();
            $table->string('address')
                ->nullable();
            $table->foreignUlid('user_id')
                ->index()
                ->constrained('users')
                ->cascadeOnDelete();
            $table->timestamps();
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
