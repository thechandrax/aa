<?php

namespace App\Http\Controllers\Admin\Report;

use App\Exports\LoginLogExport;
use App\Http\Controllers\Controller;
use App\Models\LoginLog;
use App\Services\Helper\PdfGenerator;
use App\Services\ModalIndexQuey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class LoginLogController extends Controller
{
    public function index()
    {
        adminUserHasPermission(permission: 'read');

        $buttons = [
            [
                'label' => __('Export Report'),
                'icon' => 'ph ph-download-simple',
                'type' => 'link',
                'link' => route('admin.reports.login_log.export', ['excel', ...request()->all()]),
            ],
            [
                'label' => __('Pdf Report'),
                'icon' => 'ph ph-file-pdf',
                'type' => 'link',
                'link' => route('admin.reports.login_log.export', ['pdf', ...request()->all()]),
            ],
        ];

        $user_id = request()->user_id;

        $query = LoginLog::query()->with('user:id,first_name,last_name,username,email')
            ->when($user_id, function ($query) use ($user_id) {
                return $query->where('user_id', $user_id);
            });

        $overview = [
            [
                'title' => 'Total Login By Mobile',
                'amount' => (clone $query)->whereIn('os', ['Ios', 'Android'])->count(),
                'icon' => 'ph ph-mobile',
            ],
            [
                'title' => 'Total Login By Desktop',
                'amount' => (clone $query)->whereIn('os', ['Windows', 'MacOS', 'Linux'])->count(),
                'icon' => 'ic:twotone-desktop-windows',
            ],
        ];

        $columns = [
            [
                'label' => __('User'),
                'key' => 'user',
                'header_class' => 'lg:w-[350px]',
                'render' => function ($log) {
                    return $log->user->full_name.'<br>'.$log->user->username;
                },
            ],
            [
                'label' => __('Login Time'),
                'key' => 'created_at',
                'render' => function ($log) {
                    return $log->created_at->format('Y-m-d H:i:s').' <br> '.$log->created_at->diffForHumans();
                },
            ],
            [
                'label' => __('IP Address'),
                'key' => 'ip_address',
            ],
            [
                'label' => __('Location'),
                'key' => 'location',
            ],
            [
                'label' => __('OS'),
                'key' => 'os',
            ],
            [
                'label' => __('Browser'),
                'key' => 'browser',
            ],
        ];

        $logs = ModalIndexQuey::get($query);

        return view('admin.pages.reports.login_log.index', compact('logs', 'columns', 'buttons', 'overview'));

    }

    public function getExport(Request $request, $type)
    {
        adminUserHasPermission(permission: 'read');

        $storage = Storage::disk('report');
        if ($type == 'excel') {
            Excel::store(new LoginLogExport($request->all()), 'reports/login_log.xlsx', 'report');

            return response()->download($storage->path('reports/login_log.xlsx'));
        }

        $query = LoginLog::query()->with('user:id,first_name,last_name,username,email');
        PdfGenerator::generate($query, 'reports.login_log', 'login_log.pdf');

        return response()->download($storage->path('reports/login_log.pdf'));
    }
}
