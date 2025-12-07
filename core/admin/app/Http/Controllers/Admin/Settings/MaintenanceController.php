<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $maintenance = getOptionWithJsonDecode('maintenance_mode', []);

        return view('admin.pages.settings.maintenance.index', compact('maintenance'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required',
            'countdown' => 'required',
            'description' => 'required',
        ]);

        storeOption(options: [
            'maintenance_mode' => [
                'image' => $request->image,
                'countdown' => $request->countdown,
                'description' => $request->description,
            ],
        ]);

        return response()->json(['message' => __('Maintenance mode updated.')]);
    }
}
