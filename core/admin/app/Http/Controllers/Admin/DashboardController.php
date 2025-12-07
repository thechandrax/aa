<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DepositStatusEnum;
use App\Enums\WithdrawStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\User;
use App\Models\Withdraw;
use App\Services\AdminDashboardOverview\ContestParticipantOverview;
use App\Services\AdminDashboardOverview\DepositOverview;
use App\Services\AdminDashboardOverview\QuizParticipantOverview;
use App\Services\AdminDashboardOverview\TransactionOverview;
use App\Services\AdminDashboardOverview\UserLoginLogOverview;
use App\Services\AdminDashboardOverview\WithdrawOverview;

class DashboardController extends Controller
{
    public function index()
    {
        adminUserHasPermission(permission: 'read');

        $user_query = User::query();
        $withdraw_query = Withdraw::query();

        $withdraw = [
            'total_amount' => (clone $withdraw_query)->where('status', WithdrawStatusEnum::APPROVED)->sum('amount'),
            'total_pending' => (clone $withdraw_query)->where('status', WithdrawStatusEnum::PENDING)->count(),
            'total_rejected' => (clone $withdraw_query)->where('status', WithdrawStatusEnum::REJECTED)->count(),
        ];

        $deposit_query = Deposit::query();

        $deposit = [
            'total_amount' => (clone $deposit_query)->where('status', DepositStatusEnum::PAID)->sum('amount'),
            'total_pending' => (clone $deposit_query)->where('status', DepositStatusEnum::PENDING)->count(),
            'total_failed' => (clone $deposit_query)->where('status', DepositStatusEnum::FAILED)->count(),
        ];

        $state = [
            [
                'title' => __('Total Users'),
                'data' => (clone $user_query)->count(),
                'icon' => 'ph ph-users-three',
                'url' => route('admin.users.index'),
            ],
            [
                'title' => __('Active Users'),
                'data' => (clone $user_query)->where('status', 'active')->count(),
                'icon' => 'ph ph-user-check',
                'url' => route('admin.users.index', ['type' => 'active']),
            ],
            [
                'title' => __('Inactive Users'),
                'data' => (clone $user_query)->where('status', 'inactive')->count(),
                'icon' => 'ph ph-user-minus',
                'url' => route('admin.users.index', ['type' => 'inactive']),
            ],
            [
                'title' => __('Banned Users'),
                'data' => (clone $user_query)->where('status', 'banned')->count(),
                'icon' => 'ph ph-user-minus',
                'url' => route('admin.users.index', ['type' => 'banned']),
            ],
            [
                'title' => __('Total Contests'),
                'data' => \App\Models\Quiz::count(),
                'icon' => 'ph ph-seal-question',
                'url' => route('admin.contests.index'),
            ],
            [
                'title' => __('Total Quizzes'),
                'data' => \App\Models\Quiz::count(),
                'icon' => 'ph ph-seal-percent',
                'url' => route('admin.quizzes.index'),
            ],
            [
                'title' => __('Total Withdraw Amount'),
                'data' => amountWithSymbol((clone $withdraw_query)->where('status', WithdrawStatusEnum::APPROVED)->sum('amount')),
                'icon' => 'ph ph-hand-withdraw',
                'url' => route('admin.withdrawals.index', ['status' => 'approved']),
            ],
            [
                'title' => __('Total Deposit Amount'),
                'data' => amountWithSymbol((clone $deposit_query)->where('status', DepositStatusEnum::PAID)->sum('amount')),
                'icon' => 'ph ph-hand-deposit',
                'url' => route('admin.deposits.index', ['status' => 'paid']),
            ],

        ];

        return view('admin.pages.dashboard', compact('state', 'withdraw', 'deposit'));
    }

    public function loginLogOverviewBYDay(UserLoginLogOverview $loginLogDaysOverview)
    {
        return response()->json($loginLogDaysOverview->overviewDaysBased());
    }

    public function transactionOverview(TransactionOverview $transactionOverview)
    {
        $data = $transactionOverview->overview();

        return response()->json($data);
    }

    public function withdrawalOverview(WithdrawOverview $withdrawOverview)
    {
        return response()->json($withdrawOverview->overview());
    }

    public function depositOverview(DepositOverview $depositOverview)
    {
        return response()->json($depositOverview->overview());
    }

    public function contestParticipantOverview(ContestParticipantOverview $contestParticipantOverview)
    {
        return response()->json($contestParticipantOverview->overview());
    }

    public function quizParticipantOverview(QuizParticipantOverview $quizParticipantOverview)
    {
        return response()->json($quizParticipantOverview->overview());
    }

    public function loginLogOverview(UserLoginLogOverview $loginLogOSOverview)
    {
        return response()->json($loginLogOSOverview->overviewOSBased());
    }

    public function loginLogBrowserOverview(UserLoginLogOverview $loginLogBrowserOverview)
    {
        return response()->json($loginLogBrowserOverview->overviewBrowserBased());
    }
}
