<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SocialiteController extends Controller
{
    public function index()
    {
        adminUserHasPermission(permission: 'read');

        $socials = collect(config('application_info.auth_providers', []))
            ->map(function ($provider) {
                $id = $provider['id'] ?? '';
                return [
                    'name' => $provider['name'] ?? '',
                    'key' => $id,
                    'client_id' => config("services.$id.client_id", ''),
                    'client_secret' => config("services.$id.client_secret", ''),
                    'redirect' => config("services.$id.redirect", '/callback/'.$id),
                    'is_enabled' => $provider['is_enabled'] ?? false,
                ];
            })
            ->toArray();

        $columns = [
            [
                'label' => __('Name'),
                'key' => 'name',
            ],
            [
                'label' => __('Client ID'),
                'key' => 'client_id',
            ],

            [
                'label' => __('Is Enabled'),
                'key' => 'is_enabled',
                'render' => function ($social_config) {
                    if ($social_config['is_enabled']) {
                        return '<span class="status success">'.__('Yes').'</span>';
                    } else {
                        return '<span class="status danger">'.__('No').'</span>';
                    }
                },
            ],

            [
                'label' => __('Action'),
                'render' => function ($social_config) {
                    $action_buttons = [
                        [
                            'label' => __('Edit'),
                            'icon' => 'ph ph-pencil',
                            'id' => 'social_edit_modal_id',
                            'row' => json_encode($social_config),
                            'type' => 'modal',
                            'href' => route('admin.settings.socialites.update', $social_config['key']),
                        ],
                        [
                            'label' => $social_config['is_enabled'] ? __('InActive') : __('Active'),
                            'icon' => $social_config['is_enabled'] ? 'ph ph-toggle-left' : 'ph ph-toggle-right',
                            'type' => 'link',
                            'href' => route('admin.settings.socialites.enable', $social_config['key']),
                        ],
                        [
                            'label' => __('Help'),
                            'icon' => 'ph ph-question',
                            'id' => 'social_help_modal_id',
                            'row' => json_encode(config("auth_provider_help.$social_config[key]", '') ?? ''),
                            'type' => 'modal',
                            'href' => 'javascript:void(0)',
                        ],
                    ];

                    return view('admin.components.table-action', compact('action_buttons'))->render();
                },
            ],
        ];

        return view('admin.pages.settings.social-login.index', compact('socials', 'columns'));
    }

    public function update(Request $request, $key)
    {
        adminUserHasPermission(permission: 'edit');
        $validated = $request->validate([
            'client_id' => 'required|string',
            'client_secret' => 'required|string',
            'redirect' => 'required|string',
        ]);

        storeOption([
            'socialite_providers_'.$key => [
                'service' => [
                    'client_id' => $validated['client_id'],
                    'client_secret' => $validated['client_secret'],
                    'redirect' => $validated['redirect'],
                ],
                'is_enabled' => true,
            ],
        ]);

        return response()->json(['message' => __('Settings updated successfully'), 'reload' => true]);
    }

    public function enable(Request $request, $slug)
    {
        adminUserHasPermission(permission: 'edit');

        $provider = collect(config('application_info.auth_providers'))->where('id', $slug)->first();

        storeOption([
            'socialite_providers_'.$slug => [
                'service' => config('services.'.$slug),
                'is_enabled' => ! $provider['is_enabled'],
            ],
        ]);

        return back()->withSuccess(__('Settings updated successfully'));
    }
}
