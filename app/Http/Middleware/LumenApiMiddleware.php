<?php

namespace App\Http\Middleware;

use App\Models\Config;
use Closure;
use Illuminate\Http\Request;

class LumenApiMiddleware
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
        $their_key = $request->key;
        $our_key = Config::query()->where('key', 'token')->value('value');

        if ($our_key != $their_key) return response('ok', 200);

        return $next($request);
    }
}
