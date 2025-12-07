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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('track')->nullable();
            $table->string('title')->nullable();
            $table->morphs('holder');
            $table->nullableMorphs('ref');
            $table->float('charge')->default(0);
            $table->text('note')->nullable();
            $table->enum('type', ['debit', 'credit'])->default('credit');
            $table->float('amount');
            $table->enum('matter', \App\Enums\TransactionMatterEnum::values())->nullable();
            $table->enum('status', \App\Enums\TransactionStatusEnum::values())->default(\App\Enums\TransactionStatusEnum::PENDING);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
