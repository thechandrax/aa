<?php

use App\Enums\DifficultyLevelEnums;
use App\Enums\QuizStatusEnum;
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
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->enum('quiz_level', DifficultyLevelEnums::values())->default(DifficultyLevelEnums::BEGINNER);
            $table->foreignIdFor(\App\Models\QuizCategory::class, 'category_id')->constrained('quiz_categories')->cascadeOnDelete();
            $table->string('image')->nullable();
            $table->string('banner_image')->nullable();
            $table->boolean('has_level')->default(false);
            $table->boolean('is_free')->default(false);
            $table->unsignedBigInteger('point_to_pass')->default(0); // points required to pass the quiz
            $table->enum('status', QuizStatusEnum::values())->default(QuizStatusEnum::ACTIVE);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
