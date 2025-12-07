<?php

namespace App\Http\Controllers\Api\V1\Client\Profile;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Traits\Formatter;

class BadgeController extends Controller
{
    use Formatter;

    /**
     * @OA\Get(
     *     path="/api/v1/client/profile/badges",
     *     summary="Get authenticated user's badges",
     *     tags={"Badges"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="User badges fetched successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="statusCode", type="integer", example=200),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *         @OA\JsonContent(
     *             @OA\Property(property="statusCode", type="integer", example=401),
     *             @OA\Property(property="message", type="string", example="Unauthorized")
     *         )
     *     )
     * )
     */
    public function index()
    {
        /**
         * @var \App\Models\User $user
         */
        $user = auth('client')->user();

        $badges = Badge::where('status', 'active')->get();

        foreach ($badges as $badge) {
            $badge->user_badge = $user->badges()->where('badge_id', $badge->id)->first();
        }

        return $this->withSuccess($badges);
    }
}
