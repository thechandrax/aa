<?php

namespace App\Http\Controllers\Admin\Settings\Quiz;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CoinSettingController extends Controller
{
    public function index()
    {
        adminUserHasPermission('read');

        $coin_settings = config('application_info.coins');

        return view('admin.pages.settings.quiz.coins.index', compact('coin_settings'));
    }

    public function store(Request $request)
    {
        adminUserHasPermission('edit');

        $validated = $request->validate([
            'score_ratio.coin' => 'required|numeric|min:1',
            'score_ratio.score' => 'required|numeric|min:1',
            'usd_ratio.coin' => 'required|numeric|min:1',
            'usd_ratio.usd' => 'required|numeric|min:0.01',
            'initial_balance' => 'required|numeric|min:0',
        ]);

        storeOption([
            'coin_settings' => $validated,
        ]);

        return response()->json(['message' => __('Settings updated successfully'), 'reload' => true]);
    }
}
