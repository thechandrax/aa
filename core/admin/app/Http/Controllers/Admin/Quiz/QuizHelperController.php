<?php

namespace App\Http\Controllers\Admin\Quiz;

use App\Enums\QuizStatusEnum;
use App\Exceptions\CustomWebException;
use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizCategory;
use App\Services\ModalIndexQuey;

class QuizHelperController extends Controller
{
    public function getCategories()
    {
        return ModalIndexQuey::get(QuizCategory::query(), select_columns: ['id', 'title as text']);
    }

    public function changeStatus(Quiz $quiz)
    {
        adminUserHasPermission(permission: 'edit');

        if ($quiz->questions()->count() == 0 && $quiz->status == QuizStatusEnum::INACTIVE) {
            throw new CustomWebException(__('You must add questions first.'));
        }

        $quiz->update([
            'status' => $quiz->status == QuizStatusEnum::ACTIVE ? QuizStatusEnum::INACTIVE : QuizStatusEnum::ACTIVE,
        ]);

        return redirect()->back()->withSuccess(__('Status changed successfully'));
    }
}
