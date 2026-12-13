<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use function auth;

class AdminDashboardMiddleware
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
        if (!auth()->user()->isAdmin()) return redirect('login');

        return $next($request);
    }
}
