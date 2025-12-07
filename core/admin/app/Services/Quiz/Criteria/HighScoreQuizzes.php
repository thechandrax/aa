<?php

namespace App\Services\Quiz\Criteria;

use App\Enums\UserQuizStatusEnum;
use App\Models\User;

class HighScoreQuizzes implements BadgeCriteriaInterface
{
    public function isMet(User $user, array $criteria): bool
    {
        $requiredCount = $criteria['value'] ?? 10;

        $quizzes = $user->quizzes()
            ->withSum('questions', 'score')
            ->where('status', UserQuizStatusEnum::COMPLETED)
            ->get();

        $highScoreCount = $quizzes->filter(function ($quiz) {
            $totalScore = $quiz->question_sum_score ?? 0;

            if ($totalScore === 0) {
                return false;
            }

            $percentage = ($quiz->score / $totalScore) * 100;

            return $percentage >= 90;
        })->count();

        return $highScoreCount >= $requiredCount;
    }
}
