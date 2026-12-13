<?php

namespace App\Http\Middleware;

use App\Exceptions\UnauthorizedException;
use Closure;
use Illuminate\Support\Facades\Auth;

class GroupMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param $request
     * @param Closure $next
     * @param $groups
     *
     * @return mixed
     */
    public function handle($request, Closure $next, $groups)
    {
        if (Auth::guest()) {
            throw UnauthorizedException::notLoggedIn();
        }

        $denied_groups = [];

        $groups = is_array($groups)
            ? $groups
            : explode('|', $groups);

        foreach ($groups as $group) {
            if (Auth::user()->hasGroup($group)) {
                return $next($request);
            } else {
                array_push($denied_groups, $group);
            }
        }

        throw UnauthorizedException::forGroups($denied_groups);
    }
}
