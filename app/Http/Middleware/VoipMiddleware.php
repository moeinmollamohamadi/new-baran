<?php

namespace App\Http\Middleware;

use App\Models\Config;
use Closure;
use Illuminate\Http\Request;

class VoipMiddleware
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
        if (Config::query()->where('key', 'api-call-key')->value('value') != $request->key)
            abort(501, 'Bad Request');

        return $next($request);
    }
}
