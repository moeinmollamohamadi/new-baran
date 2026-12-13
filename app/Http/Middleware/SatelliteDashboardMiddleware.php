<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SatelliteDashboardMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $is_login = session('username_satelite');
        if (isset($is_login))
            return $next($request);
        else
            return redirect('/login');
    }
}
