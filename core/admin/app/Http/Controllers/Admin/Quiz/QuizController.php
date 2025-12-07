<?php

namespace App\Http\Controllers\Admin\Quiz;

use App\Enums\QuizStatusEnum;
use App\Exceptions\CustomWebException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Quiz\QuizRequest;
use App\Models\Quiz;
use App\Services\ModalIndexQuey;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        adminUserHasPermission(permission: 'read');

        $buttons = [
            [
                'label' => __('Add New Quiz'),
                'icon' => 'ph ph-plus-bold',
                'type' => 'link',
                'link' => route('admin.quizzes.create'),
            ],
        ];

        $quizzes = ModalIndexQuey::get(model: Quiz::query(), with: ['category:id,title']);

        $columns = [
            [
                'label' => __('Title'),
                'key' => 'translation.title',
                'header_class' => 'lg:w-[350px]',
            ],
            [
                'label' => __('Category'),
                'key' => 'category.title',
            ],
            [
                'label' => __(key: 'Has level'),
                'key' => 'has_level',
                'render' => function ($quiz) {
                    return $quiz->has_level ? __('Yes') : __('No');
                },
            ],
            [
                'label' => __('Status'),
                'key' => 'status',
                'render' => function ($quiz) {
                    return '<span class="status '.$quiz->status->color().'">'.__($quiz->status->label()).'</span>';
                },
            ],
            [
                'label' => __('Action'),
                'render' => function ($quiz) {
                    $list = [
                        'label' => __('Questions'),
                        'icon' => 'ph ph-list',
                        'type' => 'link',
                        'href' => route('admin.quizzes.questions.index', ['quiz' => $quiz->id]),
                    ];

                    if ($quiz->has_level) {
                        $list = [
                            'label' => __('levels'),
                            'icon' => 'ph ph-list',
                            'type' => 'link',
                            'href' => route('admin.quizzes.question-levels.index', ['quiz' => $quiz->id]),
                        ];
                    }
                    $action_buttons = [
                        $list,
                        [
                            'label' => __('Edit'),
                            'icon' => 'ph ph-pencil',
                            'type' => 'link',
                            'href' => route('admin.quizzes.edit', $quiz->id),
                        ],
                        [
                            'label' => __('Change Status'),
                            'icon' => $quiz->status == QuizStatusEnum::ACTIVE ? 'ph ph-toggle-right' : 'ph ph-toggle-left',
                            'type' => 'link',
                            'href' => route('admin.quizzes.change-status', $quiz->id),
                        ],
                        [
                            'label' => __('Delete'),
                            'icon' => 'ph ph-trash',
                            'type' => 'delete',
                            'href' => route('admin.quizzes.destroy', $quiz->id),
                        ],
                    ];

                    return view('admin.components.table-action', compact('action_buttons'))->render();
                },
            ],
        ];

        return view('admin.pages.quiz.index', compact('quizzes', 'columns', 'buttons'));
    }

    public function create()
    {
        adminUserHasPermission(permission: 'create');

        $buttons = [
            [
                'label' => __('Back'),
                'icon' => 'ph ph-arrow-clockwise',
                'type' => 'link',
                'link' => route('admin.quizzes.index'),
            ],
        ];

        return view('admin.pages.quiz.create', compact('buttons'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(QuizRequest $request)
    {
        adminUserHasPermission(permission: 'create');

        try {
            DB::beginTransaction();

            $quiz = Quiz::create([...$request->quizValidated(), 'status' => QuizStatusEnum::INACTIVE]);

            $quiz->translations()->createMany($request->lang);

            Cache::forget("quizzes_category_{$request->category_id}");

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw new CustomWebException($th->getMessage());
        }

        return response()->json([
            'message' => __('Quiz was successfully created'),
            'redirect' => route('admin.quizzes.index'),
        ]);
    }

    public function edit(Quiz $quiz)
    {
        adminUserHasPermission(permission: 'edit');

        $buttons = [
            [
                'label' => __('Back'),
                'icon' => 'ph ph-arrow-clockwise',
                'type' => 'link',
                'link' => route('admin.quizzes.index'),
            ],
        ];

        $quiz->load('translations');

        return view('admin.pages.quiz.edit', compact('quiz', 'buttons'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(QuizRequest $request, Quiz $quiz)
    {
        adminUserHasPermission(permission: 'edit');

        if ($quiz->questions()->count() == 0 && $request->status == QuizStatusEnum::ACTIVE) {
            throw new CustomWebException(__('You must add questions first. Then you can change status to active.'));
        }

        try {
            DB::beginTransaction();

            $quiz->update($request->quizValidated());

            $quiz->translations()->delete();

            Cache::forget("quizzes_category_{$quiz->category_id}");

            $quiz->translations()->createMany($request->lang);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw new CustomWebException($th->getMessage());
        }

        return response()->json([
            'message' => __('Quiz was successfully updated'),
            'reload' => true,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quiz $quiz)
    {
        adminUserHasPermission(permission: 'delete');

        try {
            DB::beginTransaction();

            $quiz->translations()->delete();

            $quiz->delete();

            Cache::forget('quiz_list');

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw new CustomWebException($th->getMessage());
        }

        return response()->json([
            'message' => __('Quiz was successfully deleted'),
            'reload' => true,
        ]);
    }
}
