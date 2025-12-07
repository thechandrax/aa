<?php

namespace App\Http\Controllers\Api\V1\Client;

use App\Http\Controllers\Controller;
use App\Models\User;

class LeaderboardController extends Controller
{
    use \App\Traits\Formatter;

    /**
     * @OA\Get(
     *     path="/api/v1/leaderboards",
     *     summary="Get top 10 users leaderboard",
     *     description="Retrieve the top 10 users ordered by score along with their quiz and contest stats.",
     *     tags={"Leaderboard"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Leaderboard fetched successfully",
     *
     *         @OA\JsonContent(
     *             type="object",
     *
     *             @OA\Property(property="statusCode", type="integer", example=200),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="leaderboard",
     *                     type="array",
     *
     *                     @OA\Items(
     *                         type="object",
     *
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="name", type="string", example="John Doe"),
     *                         @OA\Property(property="score", type="number", format="float", example=95.5),
     *                         @OA\Property(property="quizzes_count", type="integer", example=10),
     *                         @OA\Property(property="contests_count", type="integer", example=5),
     *                         @OA\Property(property="quizzes_avg_score", type="number", format="float", example=87.2),
     *                         @OA\Property(property="contests_avg_score", type="number", format="float", example=91.3)
     *                     )
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function getTopUsers()
    {
        $users = User::query()
            ->select('id', 'first_name', 'last_name', 'avatar', 'coins', 'score')
            ->withCount('quizzes', 'contests')
            ->withAvg('quizzes', 'score')
            ->withAvg('contests', 'score')
            ->orderByDesc(request()->get('sort_by', 'score'))
            ->limit(request()->get('limit', 10))
            ->get();

        return $this->withSuccess($users);
    }
}
