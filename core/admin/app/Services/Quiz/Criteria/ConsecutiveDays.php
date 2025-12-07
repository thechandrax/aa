<?php

namespace App\Services\Quiz\Criteria;

use App\Models\User;
use Carbon\Carbon;

class ConsecutiveDays implements BadgeCriteriaInterface
{
    public function isMet(User $user, array $criteria): bool
    {
        $requiredStreak = $criteria['value'] ?? 7;

        $dates = $user->loginLogs()
            ->selectRaw('DATE(created_at) as date')
            ->groupBy('date')
            ->pluck('date')
            ->sort()
            ->values();

        if ($dates->count() < $requiredStreak) {
            return false;
        }

        $streak = 1;
        for ($i = 1; $i < $dates->count(); $i++) {
            $previous = Carbon::parse($dates[$i - 1]);
            $current = Carbon::parse($dates[$i]);

            if ($previous->copy()->addDay()->isSameDay($current)) {
                $streak++;
                if ($streak >= $requiredStreak) {
                    return true;
                }
            } else {
                $streak = 1;
            }
        }

        return false;
    }

}
