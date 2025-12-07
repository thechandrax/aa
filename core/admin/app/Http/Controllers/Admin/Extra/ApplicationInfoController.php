<?php

namespace App\Http\Controllers\Admin\Extra;

use App\Http\Controllers\Controller;

class ApplicationInfoController extends Controller
{
    public function index()
    {
        $application_info = [
            [
                'app_name' => config('app.name'),
                'version' => config('app.version'),
                'timezone' => config('app.timezone'),

            ],
            [
                'locale' => config('app.locale'),
                'url' => config('app.url'),
                'environment' => config('app.env'),
            ],
        ];
        $server_info = [
            [
                'php_version' => phpversion(),
                'laravel_version' => app()->version(),
                'node_version' => trim(shell_exec('node -v')) ?: 'Node.js Not Installed',
                'host' => gethostname() ?: 'Unknown Host',

            ], [
                'port' => $_SERVER['SERVER_PORT'] ?? 'Unknown Port',
                'protocol' => $_SERVER['SERVER_PROTOCOL'] ?? 'Unknown Protocol',
                'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown Server Software',
                'server_name' => $_SERVER['SERVER_NAME'] ?? 'Unknown Server Name',
            ],
        ];

        return view('admin.pages.extra.app-info.index', compact('application_info', 'server_info'));
    }
}
