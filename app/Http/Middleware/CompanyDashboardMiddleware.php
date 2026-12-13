<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use function auth;

class CompanyDashboardMiddleware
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

        if (!auth()->user()->isApiCompany()) return redirect()->route('login');

        return $next($request);
    }
}
