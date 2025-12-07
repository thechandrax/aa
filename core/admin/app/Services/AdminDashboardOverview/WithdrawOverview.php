<?php

namespace App\Services\AdminDashboardOverview;

use App\Enums\WithdrawStatusEnum;
use App\Models\Withdraw;
use Illuminate\Support\Facades\DB;

class WithdrawOverview extends BaseOverview
{
    public function overview()
    {
        $months = $this->getMonths();

        // Fetch withdrawal amounts grouped by month and status
        $withdrawals = DB::table('withdraws')
            ->selectRaw('MONTH(created_at) as month, status, COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupByRaw('MONTH(created_at), status')
            ->get()
            ->mapWithKeys(fn ($w) => [($w->status.'-'.($w->month - 1)) => $w->total]);

        // all data zero
        // $withdrawals = Withdraw::selectRaw('MONTH(created_at) as month, status, COUNT(*) as total')
        //     ->whereYear('created_at', now()->year)
        //     ->groupByRaw('MONTH(created_at), status')
        //     ->get()
        //     ->mapWithKeys(function ($w) {
        //         return [($w->status->value . '-' . ($w->month - 1)) => $w->total];
        //     });

        // Initialize series with zero values for all 12 months
        $series = [
            WithdrawStatusEnum::APPROVED->value => array_fill(0, 12, 0),
            WithdrawStatusEnum::PENDING->value => array_fill(0, 12, 0),
            WithdrawStatusEnum::REJECTED->value => array_fill(0, 12, 0),
        ];

        // Fill actual data into the series
        foreach ($withdrawals as $key => $total) {
            [$status, $monthIndex] = explode('-', $key);
            if (isset($series[$status])) {
                $series[$status][$monthIndex] = $total;
            }
        }

        // Format series for chart
        $formattedSeries = [
            [
                'name' => __('Approved Withdraw'),
                'type' => 'column',
                'data' => $series[WithdrawStatusEnum::APPROVED->value],
            ],
            [
                'name' => __('Pending Withdraw'),
                'type' => 'column',
                'data' => $series[WithdrawStatusEnum::PENDING->value],
            ],
            [
                'name' => __('Rejected Withdraw'),
                'type' => 'column',
                'data' => $series[WithdrawStatusEnum::REJECTED->value],
            ],
        ];

        return [
            'series' => $formattedSeries,
            'categories' => $months,
        ];
    }
}
