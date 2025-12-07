<?php

namespace App\Http\Controllers\Admin\Settings\Payment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Settings\PaymentMethodRequest;
use App\Models\PaymentMethod;
use App\Services\ModalIndexQuey;
use Cocur\Slugify\Slugify;
use Illuminate\Support\Facades\Cache;

class PaymentMethodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        adminUserHasPermission(permission: 'read');

        $buttons = [
            [
                'label' => __('Create Manual Payment Method'),
                'icon' => 'ph ph-plus-bold',
                'type' => 'link',
                'link' => route('admin.settings.payment-methods.create'),
            ],
        ];

        $paymentMethods = PaymentMethod::count();

        if (! $paymentMethods) {
            PaymentMethod::generateMethods();
            Cache::forget('payment_method_list');
        }
        $payment_methods = ModalIndexQuey::get(model: PaymentMethod::query());

        $columns = [
            [
                'label' => __('Name'),
                'key' => 'name',
                'header_class' => 'lg:w-[350px]',
                'is_sortable' => true,
            ],
            [
                'label' => __('Image'),
                'key' => 'image',
                'header_class' => 'lg:w-[200px]',
                'render' => function ($language) {
                    return $language->image ? '<img src="'.$language->image.'" width="32" height="32" alt="'.$language->name.'">' : '';
                },
            ],
            [
                'label' => __('Minimum Amount'),
                'key' => 'min',
            ],
            [
                'label' => __('Maximum Amount'),
                'key' => 'max',
            ],
            [
                'label' => __('Percentage Fee'),
                'key' => 'percentage_charge',
            ],
            [
                'label' => __('Fixed Fee'),
                'key' => 'fixed_charge',
            ],
            [
                'label' => __('Supported Currency'),
                'key' => 'supported_currencies',
                'render' => function ($language) {
                    return $language->supported_currencies ? count($language->supported_currencies) : 0;
                },
            ],
            [
                'label' => __('Type'),
                'key' => 'type',
                'is_sortable' => true,
                'render' => function ($language) {
                    $color = $language->status == 'auto' ? 'success' : 'danger';

                    return '<span class="status '.$color.' capitalize">'.$language->type.'</span>';
                },
            ],
            [
                'label' => __('Status'),
                'key' => 'status',
                'is_sortable' => true,
                'render' => function ($language) {
                    $color = $language->status == 'active' ? 'success' : 'danger';

                    return '<span class="status '.$color.' capitalize">' . __($language->status) . '</span>';
                },
            ],
            [
                'label' => __('Action'),
                'render' => function ($language) {
                    $action_buttons = [
                        [
                            'label' => __('Edit'),
                            'icon' => 'ph ph-pencil',
                            'type' => 'link',
                            'href' => route('admin.settings.payment-methods.edit', $language->id),
                        ],
                        [
                            'label' => __('Delete'),
                            'icon' => 'ph ph-trash',
                            'type' => 'delete',
                            'class' => 'form-submit-delete',
                            'href' => route('admin.settings.payment-methods.destroy', $language->id),
                        ],
                    ];

                    return view('admin.components.table-action', compact('action_buttons'))->render();
                },
            ],
        ];

        return view('admin.pages.settings.payment-method.index', compact('columns', 'payment_methods', 'buttons'));
    }

    public function create()
    {
        adminUserHasPermission(permission: 'create');

        $buttons = [
            [
                'label' => __('Back'),
                'icon' => 'lets-icons:back',
                'type' => 'link',
                'link' => route('admin.settings.payment-methods.index'),
            ],
        ];

        return view('admin.pages.settings.payment-method.create', compact('buttons'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PaymentMethodRequest $request)
    {
        adminUserHasPermission(permission: 'create');

        PaymentMethod::create([
            ...$request->validated(),
            'slug' => Slugify::create()->slugify($request->name).'-'.uniqid(),
        ]);

        Cache::forget('payment_method_list');

        return response()->json(['message' => __('Payment Method created successfully')]);
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        adminUserHasPermission(permission: 'edit');

        $buttons = [
            [
                'label' => __('Back'),
                'icon' => 'ph ph-arrow-left',
                'type' => 'link',
                'link' => route('admin.settings.payment-methods.index'),
            ],
        ];

        return view('admin.pages.settings.payment-method.edit', compact('paymentMethod', 'buttons'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PaymentMethodRequest $request, PaymentMethod $paymentMethod)
    {
        adminUserHasPermission(permission: 'edit');

        $paymentMethod->update($request->validated());

        Cache::forget('payment_method_list');

        return redirect()->back()->withSuccess(__('Payment Method updated successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PaymentMethod $paymentMethod)
    {
        adminUserHasPermission(permission: 'delete');

        $paymentMethod->delete();

        Cache::forget('payment_method_list');

        return response()->json(['message' => __('Payment Method deleted successfully')]);
    }

    public function changeStatus(PaymentMethod $paymentMethod)
    {
        adminUserHasPermission(permission: 'edit');
        $paymentMethod->update(['status' => $paymentMethod->status == 'active' ? 'inactive' : 'active']);

        return back()->with('success', __('Status changed successfully'));
    }
}
