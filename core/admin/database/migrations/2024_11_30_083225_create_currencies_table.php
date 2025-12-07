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
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('code', 10);
            $table->string('symbol', 10);
            $table->string('symbol_position', 10)->default('left');
            $table->string('thousand_separator', 10)->default(',');
            $table->string('decimal_separator', 10)->default('.');
            $table->tinyInteger('precision')->default(2);
            $table->string('rate')->default(1)->comment('rate is 1 for default currency');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
