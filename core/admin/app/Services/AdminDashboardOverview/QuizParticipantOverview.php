<?php

namespace App\Services\AdminDashboardOverview;

use App\Models\UserQuiz;
use Carbon\Carbon;

class QuizParticipantOverview extends BaseOverview
{
    /**
     * Returns participant count per quiz per day (last 15 days).
     */
    public function overview()
    {
        $fromDate = Carbon::now()->subDays(15)->startOfDay();
        $toDate = Carbon::now()->endOfDay();

        // Get participant counts grouped by date
        $participantsPerQuiz = UserQuiz::query()
            ->selectRaw('DATE(created_at) as date, COUNT(DISTINCT user_id) as participant_count')
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Create a lookup array [date => participant_count]
        $participantsData = [];
        foreach ($participantsPerQuiz as $row) {
            $participantsData[$row->date] = $row->participant_count;
        }

        // Generate full date range
        $period = new \DatePeriod(
            $fromDate,
            new \DateInterval('P1D'),
            $toDate->copy()->addDay()
        );

        $labels = [];
        $series = [];

        foreach ($period as $date) {
            $formatted = $date->format('Y-m-d');
            $labels[] = $formatted;
            $series[] = $participantsData[$formatted] ?? 0; // fill missing dates with 0
        }

        return [
            'labels' => $labels,
            'series' => $series,
        ];
    }
}
