<?php

namespace App\Http\Middleware;

use App\Exceptions\UnauthorizedException;
use Closure;
use Illuminate\Support\Facades\Auth;

class PermissionOrGroupMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param $request
     * @param Closure $next
     * @param $groupOrPermissions
     *
     * @return mixed
     */
    public function handle($request, Closure $next, $groupOrPermissions)
    {
        if (Auth::guest()) {
            throw UnauthorizedException::notLoggedIn();
        }

        $permissions = is_array($groupOrPermissions)
            ? $groupOrPermissions
            : explode('|', $groupOrPermissions);

        if (!$this->hasAnyPermission(Auth::user(), $permissions)
            && !$this->hasAnyGroup(Auth::user(), $permissions)) {
            throw UnauthorizedException::forGroupsOrPermissions();
        }

        return $next($request);
    }

    /**
     * @param $user
     * @param array $permissions
     * @return bool
     */
    private function hasAnyPermission($user, array $permissions)
    {
        foreach ($permissions as $permission) {
            if ($user->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param $user
     * @param array $groups
     * @return bool
     */
    private function hasAnyGroup($user, array $groups)
    {
        foreach ($groups as $group) {
            if ($user->hasGroup($group)) {
                return true;
            }
        }

        return false;
    }
}
