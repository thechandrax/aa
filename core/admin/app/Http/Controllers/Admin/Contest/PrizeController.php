<?php

namespace App\Http\Controllers\Admin\Contest;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Contest\PrizeRequest;
use App\Models\Contest;

class PrizeController extends Controller
{
    public function index(Contest $contest)
    {
        adminUserHasPermission(permission: 'read');

        $buttons = [
            [
                'label' => __('Add New Prize'),
                'icon' => 'ph ph-plus-bold',
                'type' => 'modal',
                'id' => 'create-prize-modal',
                'href' => route('admin.contests.prizes.store', ['contest' => $contest->id]),
            ],
            [
                'label' => __('Back'),
                'icon' => 'ph ph-arrow-clockwise',
                'type' => 'link',
                'link' => route('admin.contests.index'),
            ],
        ];

        $prizes = $contest->prizes()->orderBy('rank', 'asc')->get();

        return view('admin.pages.contests.prizes.index', compact('prizes', 'contest', 'buttons'));
    }

    public function store(PrizeRequest $request, Contest $contest)
    {
        adminUserHasPermission(permission: 'create');

        $contest->prizes()->create($request->validated());

        return response()->json([
            'reload' => true,
            'message' => __('Prize created successfully.'),
        ]);
    }

    public function update(PrizeRequest $request, Contest $contest, $prizeId)
    {
        adminUserHasPermission(permission: 'edit');

        $prize = $contest->prizes()->findOrFail($prizeId);
        $prize->update($request->validated());

        return response()->json([
            'reload' => true,
            'message' => __('Prize updated successfully.'),
        ]);
    }

    public function destroy(Contest $contest, $prizeId)
    {
        adminUserHasPermission(permission: 'delete');

        $prize = $contest->prizes()->findOrFail($prizeId);
        $prize->delete();

        return response()->json([
            'reload' => true,
            'message' => __('Prize deleted successfully.'),
        ]);
    }
}
