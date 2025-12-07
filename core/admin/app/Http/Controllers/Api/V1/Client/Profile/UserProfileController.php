<?php

namespace App\Http\Controllers\Api\V1\Client\Profile;

use App\Exceptions\CustomWebException;
use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\UserQuiz;
use App\Traits\Formatter;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    use Formatter;

    /**
     * @OA\Get(
     *     path="/api/v1/profile/statistics",
     *     summary="Get authenticated user's statistics",
     *     tags={"User Statistics"},
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="User statistics fetched successfully",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="integer", example=200),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="user", type="object"),
     *                 @OA\Property(property="total_quizzes", type="integer", example=100),
     *                 @OA\Property(property="average_score", type="number", format="float", example=85.5),
     *                 @OA\Property(property="rank_percentile", type="number", format="float", example=75.5),
     *                 @OA\Property(property="level", type="integer", example=5),
     *                 @OA\Property(property="level_progress", type="number", format="float", example=42.3)
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="integer", example=401),
     *             @OA\Property(property="message", type="string", example="Unauthorized")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="integer", example=500),
     *             @OA\Property(property="message", type="string", example="Something went wrong")
     *         )
     *     )
     * )
     */
    public function getProfileStatistics(Request $request)
    {
        try {
            /**
             * @var \App\Models\User $user
             */
            $user = $request->user('client');

            $loginDates = $user->loginLogs()
                ->orderBy('created_at', 'desc')
                ->pluck('created_at')
                ->map(fn ($date) => $date->toDateString())
                ->unique()
                ->values();

            $streak = 0;

            foreach ($loginDates as $index => $loginDate) {
                $expectedDate = now()->subDays($index)->toDateString();

                if ($loginDate === $expectedDate) {
                    $streak++;
                } else {
                    break; // streak ends
                }
            }

            $user->loadCount('quizzes');

            $totalQuizScore = Quiz::whereRelation('userQuizzes', 'user_id', $user->id)
                ->withSum('questions', 'score')
                ->get()->sum('questions_sum_score');
            $all_answers = $user->load(['quizzes' => function ($query) {
                $query->withSum(['answers' => function ($query) {
                    $query->where('is_correct', true);
                }], 'score');
            }]);

            $myScore = $all_answers->quizzes->sum('answers_sum_score');

            $user->quizzes_avg_score = $myScore > 0 ? ($myScore / $totalQuizScore) * 100 : 0;

            $startOfMonth = now()->startOfMonth();
            $endOfMonth = now()->endOfMonth();

            $rank = UserQuiz::whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->selectRaw('user_id, RANK() OVER (ORDER BY score DESC) as position')
                ->where('user_id', $user->id)
                ->first()
                ->position ?? 0;
            $progress = [
                'member_since' => $user->created_at->format('M d, Y'),
                'total_quizzes' => $user->quizzes_count ?? 0,
                'streak' => $streak > 0 ? __("$streak-day streak") : __('No streak'),
                'average_score' => $user->quizzes_avg_score !== null
                                        ? round($user->quizzes_avg_score, 2).'/100'
                                        : 'N/A',
                'rank_percentile' => $rank,
                'level_number' => $user->level['position'] ?? 0,
                'level_title' => $user->level['title'] ?? 'N/A',
                'level_progress' => $user->level_progress ?? 0,
            ];

            return $this->withSuccess($progress);

        } catch (\Throwable $e) {
            report($e); // optional: log error

            return $this->withError(__('Something went wrong: ').$e->getMessage());
        }
    }

    /**
     * @OA\Post(
     *     path="/api/v1/profile/2fa/toggle",
     *     summary="Toggle 2FA status",
     *     tags={"Security"},
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="2FA toggled successfully",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="integer", example=200),
     *             @OA\Property(property="is_2fa_enabled", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="2FA enabled")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     )
     * )
     */
    public function toggle2fa(Request $request)
    {
        /**
         * @var \App\Models\User $user
         */
        $user = $request->user('client');

        if (! $user->email_verified_at) {
            throw new CustomWebException(__('You need to verify your email first.'));
        }

        $user->is_2fa_enabled = $user->is_2fa_enabled ? 0 : 1;
        $user->save();

        $message = $user->is_2fa_enabled ? '2FA enabled' : '2FA disabled';

        return $this->withSuccess(__($message));
    }
}
