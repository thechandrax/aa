<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Services\ModalIndexQuey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        adminUserHasPermission(permission: 'read');

        $buttons = [
            [
                'label' => __('Back'),
                'icon' => 'ph ph-arrow-clockwise',
                'type' => 'link',
                'link' => route('admin.settings.frontend-sections.edit', ['frontend_section' => 'faqs']),
            ],
            [
                'label' => __('Create'),
                'icon' => 'ph ph-plus-bold',
                'type' => 'modal',
                'id' => 'faq_create_modal',
                'href' => route('admin.settings.faqs.store'),
            ],
        ];

        $faqs = ModalIndexQuey::get(model: Faq::query());

        $columns = [
            [
                'label' => __('Question'),
                'key' => 'question',
                'header_class' => 'lg:w-[350px]',
            ],
            [
                'label' => __('Answer'),
                'key' => 'answer',
                'render' => function ($faq) {
                    return '<span class="s-text font-medium">'.Str::limit($faq->answer, 50).'</span>';
                },
            ],

            [
                'label' => __('Action'),
                'render' => function ($faq) {
                    $action_buttons = [
                        [
                            'label' => __('Edit'),
                            'icon' => 'ph ph-pencil',
                            'id' => 'faq_edit_modal',
                            'row' => $faq,
                            'type' => 'modal',
                            'href' => route('admin.settings.faqs.update', $faq->id),
                        ],
                        [
                            'label' => __('Delete'),
                            'icon' => 'ph ph-trash',
                            'type' => 'delete',
                            'class' => 'form-submit-delete',
                            'href' => route('admin.settings.faqs.destroy', $faq->id),
                        ],
                    ];

                    return view('admin.components.table-action', compact('action_buttons'))->render();
                },
            ],
        ];

        return view('admin.pages.settings.manage-pages-sections.sections.faq', compact('faqs', 'columns', 'buttons'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required',
            'answer' => 'required',
        ]);

        Faq::create($validated);

        Cache::forget('faqs_list'); // refresh

        return response()->json(['reload' => true, 'message' => __('Faq created successfully')]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question' => 'required',
            'answer' => 'required',
        ]);

        $faq->update($validated);

        Cache::forget('faqs_list');

        return response()->json(['reload' => true, 'message' => __('Faq updated successfully')]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Faq $faq)
    {
        $faq->delete();

        Cache::forget('faqs_list');

        return redirect()->back()->withSuccess(__('Faq deleted successfully'));
    }
}
