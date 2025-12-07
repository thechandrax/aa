<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\ModalIndexQuey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class TestimonialController extends Controller
{
    public function index()
    {
        adminUserHasPermission(permission: 'read');

        $buttons = [
            [
                'label' => __('Back'),
                'icon' => 'ph ph-arrow-clockwise',
                'type' => 'link',
                'link' => route('admin.settings.frontend-sections.edit', ['frontend_section' => 'testimonials']),
            ],
            [
                'label' => __('Create'),
                'icon' => 'ph ph-plus-bold',
                'type' => 'modal',
                'id' => 'testimonial_create_modal',
                'href' => route('admin.settings.testimonials.store'),
            ],
        ];

        $testimonials = ModalIndexQuey::get(model: Testimonial::query());

        $columns = [
            [
                'label' => __('Name'),
                'key' => 'name',
                'header_class' => 'lg:w-[350px]',
            ],
            [
                'label' => __('Image'),
                'key' => 'image',
                'render' => function ($tame) {
                    return '<img src="'.placeImage($tame->image).'" class="w-12 h-12 rounded-full object-cover" alt="">';
                },
            ],
            [
                'label' => __('Designation'),
                'key' => 'designation',
            ],
            [
                'label' => __('Description'),
                'key' => 'description',
                'render' => function ($tame) {
                    return Str::limit($tame->description, 50);
                },
            ],
            [
                'label' => __('Status'),
                'key' => 'status',
                'render' => function ($tame) {
                    return "<span class='status ".($tame->status == 'active' ? 'success' : 'danger')."'>".ucfirst($tame->status).'</span>';
                },
            ],
            [
                'label' => __('Action'),
                'render' => function ($testimonial) {
                    $action_buttons = [
                        [
                            'label' => __('Edit'),
                            'icon' => 'ph ph-pencil',
                            'id' => 'testimonial_edit_modal',
                            'row' => $testimonial,
                            'type' => 'modal',
                            'href' => route('admin.settings.testimonials.update', $testimonial->id),
                        ],
                        [
                            'label' => __('Delete'),
                            'icon' => 'ph ph-trash',
                            'type' => 'delete',
                            'class' => 'form-submit-delete',
                            'href' => route('admin.settings.testimonials.destroy', $testimonial->id),
                        ],
                    ];

                    return view('admin.components.table-action', compact('action_buttons'))->render();
                },
            ],
        ];

        return view('admin.pages.settings.manage-pages-sections.sections.testimonial', compact('testimonials', 'columns', 'buttons'));
    }

    public function store(Request $request)
    {
        adminUserHasPermission(permission: 'create');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required',
            'designation' => 'nullable|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:active,inactive',
        ]);

        Testimonial::create($validated);

        Cache::forget('testimonials_list');

        return response()->json(['reload' => true, 'message' => __('Testimonial created successfully')]);
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        adminUserHasPermission(permission: 'edit');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|string',
            'designation' => 'nullable|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:active,inactive',
        ]);

        $testimonial->update($validated);

        Cache::forget('testimonials_list');

        return response()->json(['reload' => true, 'message' => __('Testimonial updated successfully')]);
    }

    public function destroy(Testimonial $testimonial)
    {
        adminUserHasPermission(permission: 'delete');

        $testimonial->delete();

        Cache::forget('testimonials_list');

        return redirect()->back()->withSuccess(__('Testimonial deleted successfully'));
    }
}
