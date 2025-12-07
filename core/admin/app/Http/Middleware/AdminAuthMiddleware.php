<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->url() == url('/')) {

            if (auth()->guard('admin')->check()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('admin.login');
        }

        if (! auth()->guard('admin')->check() && $request->url() != url('/admin/login')) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
