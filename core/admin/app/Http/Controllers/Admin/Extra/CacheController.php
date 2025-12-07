<?php

namespace App\Http\Controllers\Admin\Extra;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;

class CacheController extends Controller
{
    public function cacheClear($command)
    {
        try {
            Artisan::call($command);
        } catch (\Exception $exception) {
            return redirect()->back()->withError($exception->getMessage());
        }

        return redirect()->back()->withSuccess(__('Cache cleared successfully'));
    }

    public function clearAll()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');

        } catch (\Exception $exception) {
            return redirect()->back()->withError($exception->getMessage());
        }

        return redirect()->back()->withSuccess(__('Cache cleared successfully'));
    }
}
