<?php

namespace App\Http\Controllers\Api\V1\Client\Profile;

use App\Enums\UserQuizStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ModalIndexQuey;
use App\Traits\Formatter;

class QuizHistoryController extends Controller
{
    use Formatter;

    /**
     * @OA\Post(
     *     path="/api/v1/profile/statistics",
     *     summary="Get authenticated user's statistics",
     *     tags={"dashboard"},
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="2FA toggled successfully",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="integer", example=200),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="member_since", type="string", example="Aug 06, 2025"),
     *                 @OA\Property(property="total_quizzes", type="integer", example=100),
     *                 @OA\Property(property="streak", type="string", example="2-day streak"),
     *                @OA\Property(property="average_score", type="string", example="4.29/100")
     *              )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     )
     * )
     */
    public function getQuizHistory()
    {
        /**
         * @var \App\Models\User $user
         */
        $user = auth('client')->user();
        $type = request('type', 'quiz');

        $history = [];

        if ($type == 'quiz') {
            $history = ModalIndexQuey::get($user->quizzes()
                ->withSum('answers', 'score')
                ->withSum('answers', 'taken_time')
                ->withCount([
                    'answers',
                    'Userlevels as user_level_completed' => fn ($query) => $query->where('status', UserQuizStatusEnum::COMPLETED),
                    'Userlevels as user_level_pending' => fn ($query) => $query->whereIn('status', [UserQuizStatusEnum::PENDING, UserQuizStatusEnum::IN_PROGRESS]),
                ]),
                [
                    'quiz' => fn ($query) => $query->withCount(['questions']),
                ]);
        } else {
            $history = ModalIndexQuey::get($user->contests()
                ->withSum('answers', 'score')
                ->withSum('answers', 'taken_time')
                ->withCount(['answers']), [
                    'contest' => fn ($query) => $query->withCount(['questions']),
                    'prize',
                ]);
        }

        return $this->withSuccess($history);
    }

    public function getLeaderBoards()
    {
        $query = User::query();

        $users = $query->orderBy('score', 'desc')
            ->select('id', 'first_name', 'last_name', 'score', 'coins', 'avatar')
            ->limit(10)
            ->withCount('quizzes', 'contests')
            ->withAvg('quizzes', 'score')
            ->withAvg('contests', 'score')
            ->get();

        return $this->withSuccess($users);
    }
}
