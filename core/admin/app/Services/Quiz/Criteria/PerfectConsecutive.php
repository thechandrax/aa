<?php

namespace App\Services\Quiz\Criteria;

use App\Enums\UserQuizStatusEnum;
use App\Models\User;

class PerfectConsecutive implements BadgeCriteriaInterface
{
    public function isMet(User $user, array $criteria): bool
    {
        $quizzes = $user->quizzes()
            ->withSum('questions', 'score')
            ->latest('created_at')
            ->where('status', UserQuizStatusEnum::COMPLETED)
            ->limit($criteria['value'])
            ->get();


        foreach($quizzes as $quiz){
            $totalScore = $quiz->question_sum_score ?? 0;
            $percentage = ($quiz->score / $totalScore) * 100;
            if($percentage < 100){
                return false;
            }
        }
        return true;

    }
}
