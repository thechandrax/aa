<?php

namespace App\Models;

use App\Exceptions\CustomWebException;
use Illuminate\Database\Eloquent\Model;

class QuizUserLevel extends Model
{
    protected $table = 'quiz_user_levels';

    protected $fillable = [
        'user_quiz_id',
        'question_level_id',
        'status',
    ];

    protected $casts = [
        'status' => \App\Enums\UserQuizStatusEnum::class,
    ];

    public function userQuiz()
    {
        return $this->belongsTo(UserQuiz::class, 'user_quiz_id');
    }

    public function questionLevel()
    {
        return $this->belongsTo(QuestionLevel::class, 'question_level_id');
    }

    public function nextLevel()
    {
        $currentLevel = $this?->questionLevel?->level?->slug;

        $lastLevelNo = (int) substr($currentLevel, -1);

        $nextLevelNo = $lastLevelNo + 1;

        $nextLevel = level::where('slug', "level-$nextLevelNo")->first();

        if (! $nextLevel) {
            throw new CustomWebException(__('Level not found!'));
        }

        $quizId = $this?->questionLevel?->quiz_id;

        $nextQuestionLevel = QuestionLevel::where('level_id', $nextLevel->id)
            ->where('quiz_id', $quizId)
            ->first();

        if (! $nextQuestionLevel) {
            throw new CustomWebException(__('Question Level not found!'));
        }

        return $nextQuestionLevel;

    }
}
