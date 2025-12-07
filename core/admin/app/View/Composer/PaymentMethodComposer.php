<?php

namespace App\View\Composer;

use Cache;
use Illuminate\View\View;

class PaymentMethodComposer
{
    public function compose(View $view)
    {
        $payment_methods = Cache::rememberForever('payment_method_list', function () {
            return \App\Models\PaymentMethod::active()->select(
                'id',
                'name',
                'image',
                'fixed_charge',
                'percent_charge',
                'slug',
                'supported_currencies',
                'min',
                'max',
                'type',
            )->get();
        });
        $view->with('payment_methods', $payment_methods);
    }
}
