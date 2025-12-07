<?php

namespace App\Http\Controllers\Api\V1\Client\Contest;

use App\Enums\CoinMatterEnum;
use App\Enums\ContestStatusEnum;
use App\Enums\ParticipantStatusEnum;
use App\Events\BadgeEarned;
use App\Events\CoinLogEvent;
use App\Exceptions\CustomWebException;
use App\Http\Controllers\Controller;
use App\Models\Contest;
use App\Models\ContestCategory;
use App\Services\Coin\CoinService;
use App\Services\ModalIndexQuey;
use App\Traits\Formatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContestController extends Controller
{
    use Formatter;

    /**
     * @OA\Get(
     *     path="/api/v1/contest-categories",
     *     tags={"Contest"},
     *     summary="get all category",
     *     description="getting all categories",
     *
     *     @OA\Response(
     *         response=200,
     *         description="list of categories",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="token", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Something went wrong.")
     *         )
     *     )
     * )
     * )
     */
    public function getCategories()
    {
        $query = ContestCategory::query();

        $categories = ModalIndexQuey::get(
            model: $query
        );

        return $this->withSuccess($categories);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/contests",
     *     tags={"Contest"},
     *     summary="get all contests",
     *     description="getting all contests",
     *
     *     @OA\Response(
     *         response=200,
     *         description="list of contests",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="token", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Something went wrong.")
     *         )
     *     )
     * )
     * )
     */
    public function getContests()
    {
        $category = request('category', 'all');
        $status = request('status', '');

        $query = Contest::query()
            ->active()
            ->when($category !== 'all', fn ($query) => $query->whereRelation('category', 'slug', $category))
            ->when($status, fn ($query) => $query->where('status', $status)->where('start_time', '>', now()))
            ->withCount([
                'questions',
                'participants',
            ])
            ->withSum('questions', 'time_limit')
            ->orderByDesc('is_featured');

        /**
         * @var \App\Models\User $user
         */
        $user = auth('client')->user();

        $contests = ModalIndexQuey::get(
            model: $query,
            with: ['category:id,title', 'prizes' => fn ($query) => $query->orderBy('amount', 'desc')->limit(1)]
        );

        if ($user) {
            $favorites = $user->favorites()->where('favorable_type', get_class(new Contest))->pluck('favorable_id')->toArray();

            // Transform paginated items
            $contests->getCollection()->transform(function ($contest) use ($favorites, &$user) {
                return [
                    ...$contest->toArray(),
                    'taken_status' => $user->contests()->where('contest_id', $contest->id)->first()?->status ?? null,
                    'is_favorite' => in_array($contest->id, $favorites),
                ];
            });
        }

        return $this->withSuccess($contests);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/single-contest/{contest}",
     *     tags={"Contest"},
     *     summary="get the single contest",
     *     description="get the single contest",
     *     security={{"bearer": {}}},
     *
     *     @OA\Parameter(
     *         name="slug",
     *         in="path",
     *         required=true,
     *        description="Contest slug",
     *
     *        @OA\Schema(type="string", example="example-contest-slug"
     *        )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="getting single contest",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="token", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Something went wrong.")
     *         )
     *     )
     * )
     * )
     */
    public function getSingleContest($slug)
    {
        /**
         * @var \App\Models\User $user
         */
        $user = auth('client')->user();

        $withQuestion = request()->has('with_questions') && request()->get('with_questions') === 'true';

        $contest = Contest::whereRelation('translations', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })->firstOrFail();

        $user_participation = $user ? $user->contests()
            ->where('contest_id', $contest->id)
            ->first() : null;

        $egerLoads = [
            'category:id,title',
            'prizes',
        ];

        if ($user_participation) {
            $egerLoads = [
                ...$egerLoads,
                'participants' => fn ($query) => $query->where('id', $user_participation->id)->limit(1),
            ];
            if ($withQuestion) {
                $egerLoads = [
                    ...$egerLoads,
                    'questions',
                ];
            }
        }

        $details = $contest->load($egerLoads)->loadCount('questions', 'participants')->loadSum('questions', 'time_limit');

        $details->has_taken = $user_participation !== null;

        if ($user_participation && $withQuestion) {
            $details->questions->each(function ($question) use ($user_participation) {
                $question->isAlreadyAnswered = $question->answers()->where('contest_participant_id', $user_participation->id)->exists();
            });
        }

        return $this->withSuccess($details);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/contest-participants/{contest}",
     *     tags={"Contest"},
     *     summary="get the single contest participants",
     *     description="get the single contest participants",
     *     security={{"bearer": {}}},
     *
     *     @OA\Parameter(
     *         name="slug",
     *         in="path",
     *         required=true,
     *        description="Contest slug",
     *
     *        @OA\Schema(type="string", example="example-contest-slug"
     *        )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="getting single contest",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Data not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Something went wrong.")
     *         )
     *     )
     * )
     * )
     */
    public function getContestParticipants($slug)
    {

        $contest = Contest::whereRelation('translations', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })->first();

        if (! $contest) {
            throw new CustomWebException(__('Contest not found'));
        }

        $participants = $contest->participants()
            ->with(['user:id,first_name,last_name,avatar', 'prize:id,name,amount,rank'])
            ->orderByDesc('score')
            ->orderByDesc('time_taken')
            ->paginate(config('extra_service.site_pagination_config.per_page'));

        return $this->withSuccess($participants);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/join-contest/{slug}",
     *     summary="Join Contest",
     *     description="user can join a contest by slug",
     *     tags={"Contest"},
     *     security={{"bearer": {}}},
     *
     *     @OA\Response(
     *         response=200,
     *          description="Success",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="is_correct", type="boolean", example=true),
     *             @OA\Property(property="correct_answers", type="string", example="")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="User not found.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=404),
     *             @OA\Property(property="message", type="string", example="User not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=422),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 additionalProperties={
     *                     @OA\Property(type="array", @OA\Items(type="string"))
     *                 },
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Invalid OTP.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=401),
     *             @OA\Property(property="message", type="string", example="Invalid OTP")
     *         )
     *     )
     * )
     */
    public function joinToContest($slug)
    {
        /**
         * @var \App\Models\User $user
         */
        $user = auth('client')->user();

        $contest = Contest::whereRelation('translations', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })->firstOrFail();

        if (in_array($contest->status, [ContestStatusEnum::DRAFT, ContestStatusEnum::COMPLETED])) {
            throw new CustomWebException(__('You can not join this contest.'));
        }

        $already_participated = $user->contests()
            ->where('contest_id', $contest->id)
            ->exists();

        if ($already_participated) {
            throw new CustomWebException(__('You have already joined this contest'));
        }

        if (! $contest->is_free && $contest->entry_fee > $user->coins) {
            throw new CustomWebException(__('You do not have enough points to start this contest'));
        }

        DB::beginTransaction();

        try {
            $user->contests()->create([
                'contest_id' => $contest->id,
            ]);

            if (! $contest->is_free) {
                $user->decrement('coins', $contest->is_free ? 0 : $contest->entry_fee);
                event(new CoinLogEvent($user, CoinMatterEnum::BALANCE_DEDUCT, $contest->entry_fee, '-'));
            }

            event(new BadgeEarned($user));

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->withError($th->getMessage());
        }

        return $this->withSuccess([
            'status' => 'success',
            'message' => __('You have successfully joined the contest!'),
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/question-answer/{contest}/{question}",
     *     summary="Submit contest answer",
     *     description="Submit contest answer",
     *     tags={"Contest"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"answers", "time_taken"},
     *
     *             @OA\Property(
     *                 property="answers",
     *                 type="string",
     *                 description="The answers submitted by the user."
     *             ),
     *             @OA\Property(
     *                 property="time_taken",
     *                 type="string",
     *                 description="The time taken by the user to complete the contest."
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *          description="Success",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="is_correct", type="boolean", example=true),
     *             @OA\Property(property="correct_answers", type="string", example="")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="User not found.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=404),
     *             @OA\Property(property="message", type="string", example="User not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation error.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=422),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 additionalProperties={
     *                     @OA\Property(type="array", @OA\Items(type="string"))
     *                 },
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Invalid OTP.",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=401),
     *             @OA\Property(property="message", type="string", example="Invalid OTP")
     *         )
     *     )
     * )
     */
    public function submitAnswer(Request $request, $contestSlug, $questionSlug)
    {
        $validated = $request->validate([
            'answers' => 'required|array',
            'taken_time' => 'required|integer',
        ]);

        /**
         * @var \App\Models\User $user
         */
        $user = auth('client')->user();

        $contest = Contest::whereRelation('translations', function ($query) use ($contestSlug) {
            $query->where('slug', $contestSlug);
        })->firstOrFail();

        $participation = $user->contests()
            ->where('contest_id', $contest->id)
            ->whereIn('status', [ParticipantStatusEnum::PENDING, ParticipantStatusEnum::RUNNING])
            ->first();

        if (! $participation) {
            throw new CustomWebException(__('You are not a participant in this contest!'));
        }

        $question = $contest->questions()
            ->whereRelation('translations', function ($query) use ($questionSlug) {
                $query->where('slug', $questionSlug);
            })->firstOrFail();

        try {
            // check the answers is correct
            $is_correct = $question->checkAnswer($validated['answers']);
            $score = $is_correct ? $question->score : 0;

            $alreadySubmitted = $participation->answers()
                ->where('contest_question_id', $question->id)
                ->exists();

            // check already submitted or not
            if ($alreadySubmitted) {
                throw new CustomWebException(__('You have already submitted this question'));
            }
            DB::beginTransaction();
            // increment the user's score
            $user->increment('score', $score);
            // create the contest answer
            $question->answers()->create([
                'contest_participant_id' => $participation->id,
                'contest_question_id' => $question->id,
                'answer_text' => $validated['answers'],
                'taken_time' => $validated['taken_time'],
                'score' => $score,
                'is_correct' => $is_correct,
            ]);

            if ($participation->status === ParticipantStatusEnum::PENDING) {
                $participation->update([
                    'status' => ParticipantStatusEnum::RUNNING,
                ]);
            }

            // update the participation status if all questions are answered
            if ($contest->questions()->count() === $participation->answers()->count()) {
                $score = $participation->answers()->sum('score');
                $total_time = $participation->answers()->sum('taken_time');
                $participation->update([
                    'status' => ParticipantStatusEnum::SUBMITTED,
                    'submitted_at' => now(),
                    'score' => $score,
                    'time_taken' => $total_time,
                ]);
                // add coins based on the score
                $coins = CoinService::calculateCoinsFromPoints($score);
                if ($coins > 0) {
                    // increment the user's coins
                    $user->increment('coins', $coins);
                    event(new CoinLogEvent($user, CoinMatterEnum::BALANCE_ADD, $coins, '+'));
                }
                event(new BadgeEarned($user));
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->withError($th->getMessage());
        }

        return $this->withSuccess([
            'is_correct' => $is_correct,
            'correct_answers' => $question->correct_answers,
            'message' => $is_correct ? __('Correct answer!') : __('Incorrect answer!'),
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/contest-result/{contest}",
     *     tags={"Contest"},
     *     summary="get the contest result",
     *     description="get the contest result",
     *     security={{"bearer": {}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="getting contest result",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="statusCode", type="number", example=200),
     *             @OA\Property(property="token", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="not found")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Something went wrong.")
     *         )
     *     )
     * )
     * )
     */
    public function getContestResult($slug)
    {
        $contest = Contest::whereRelation('translations', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })->firstOrFail();

        /**
         * @var \App\Models\User $user
         */
        $user = auth('client')->user();

        $participation = $user->contests()
            ->where('contest_id', $contest->id)
            ->whereIn('status', [ParticipantStatusEnum::PENDING, ParticipantStatusEnum::RUNNING, ParticipantStatusEnum::SUBMITTED])
            ->first();

        if (! $participation) {
            throw new CustomWebException(__('You have not participated in this contest'));
        }

        $questions = $contest->questions()->with(['answers' => fn ($q) => $q->where('contest_participant_id', $participation?->id)])->get();

        return $this->withSuccess([
            'questions' => $questions,
            'answers' => $participation->answers,
        ]);
    }
}
