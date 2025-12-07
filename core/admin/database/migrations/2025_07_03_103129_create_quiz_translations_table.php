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
        Schema::create('quiz_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Quiz::class)->constrained()->cascadeOnDelete();
            $table->string('locale');
            $table->string('title');
            $table->longText('tags')->nullable();
            $table->string('slug')->unique();
            $table->longText('description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_translations');
    }
};
