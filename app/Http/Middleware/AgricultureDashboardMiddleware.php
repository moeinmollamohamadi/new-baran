<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AgricultureDashboardMiddleware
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
        if (!auth()->check()) return redirect('login');

        if (!auth()->user()->isAgricul()) return redirect('login');

        return $next($request);
    }
}
