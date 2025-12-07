<?php

namespace App\Services\AdminDashboardOverview;

use App\Enums\DepositStatusEnum;
use Illuminate\Support\Facades\DB;

class DepositOverview extends BaseOverview
{
    public function overview()
    {
        $months = $this->getMonths();

        // Fetch deposit counts grouped by month and status
        $deposits = DB::table('deposits')
            ->selectRaw('MONTH(created_at) as month, status, COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupByRaw('MONTH(created_at), status')
            ->get()
            ->mapWithKeys(fn ($d) => [($d->status . '-' . ($d->month - 1)) => $d->total]);

        // Initialize series for each status you want to track on the chart
        $statusesToShow = [
            DepositStatusEnum::PAID,

            DepositStatusEnum::FAILED,
            DepositStatusEnum::PENDING,
            DepositStatusEnum::CONFIRMED,

            DepositStatusEnum::CANCELLED,
        ];

        $series = [];
        foreach ($statusesToShow as $status) {
            $series[$status->value] = array_fill(0, 12, 0);
        }

        // Populate data into series
        foreach ($deposits as $key => $total) {
            [$status, $monthIndex] = explode('-', $key);
            if (isset($series[$status])) {
                $series[$status][$monthIndex] = $total;
            }
        }

        // Format for chart output
        $formattedSeries = array_map(function ($status) use ($series) {
            return [
                'name' => __($status->label() . ' Deposit'),
                'type' => 'column',
                'data' => $series[$status->value],
            ];
        }, $statusesToShow);

        return [
            'series' => $formattedSeries,
            'categories' => $months,
        ];
    }
}
