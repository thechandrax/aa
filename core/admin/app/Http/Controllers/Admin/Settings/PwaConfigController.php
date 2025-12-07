<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PwaConfigController extends Controller
{
    public function index(Request $request)
    {
        adminUserHasPermission(permission: 'read');

        $buttons = [
            [
                'label' => __('Back'),
                'icon' => 'ph ph-arrow-clockwise',
                'type' => 'link',
                'link' => route('admin.settings.index'),
            ],
        ];

        $pwa = config('pwa');

        return view('admin.pages.settings.pwa-configuration.index', compact('buttons', 'pwa'));
    }

    public function store(Request $request)
    {
        adminUserHasPermission(permission: 'edit');
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'background_color' => 'required',
            'theme_color' => 'nullable|string',
            'icons' => 'nullable|array',
            'icons.*.src' => 'nullable|string',
        ]);

        if (isset($validated['icons']) && count($validated['icons']) > 0) {
            $validated['icons'] = array_map(function ($icon) {
                return [
                    'src' => $icon['src'],
                    'sizes' => '192x192',
                    'type' => 'image/png',
                ];
            }, $validated['icons']);
        }

        storeOption([
            'pwa_config' => $validated,
        ]);

        return response()->json(['message' => __('Settings updated successfully'), 'reload' => true]);
    }
}
