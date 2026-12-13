<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Kavoshgaran\Session\SessionManager;

class OwnerDashboardSelectionMiddleware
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
        $selHole = SessionManager::getHoleId();
        $selPiece = SessionManager::getPieceId();

        if (!$selHole) return redirect('/SelectHole');
        if (!$selPiece) return redirect('/SelectHole');

        return $next($request);
    }
}
