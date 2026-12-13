<?php

namespace App\Http;

use App\Http\Middleware\AdminDashboardMiddleware;
use App\Http\Middleware\AgentDashboardMiddleware;
use App\Http\Middleware\AgricultureDashboardMiddleware;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\CompanyDashboardMiddleware;
use App\Http\Middleware\DeveloperDashboardMiddleware;
use App\Http\Middleware\EncryptCookies;
use App\Http\Middleware\GroupMiddleware;
use App\Http\Middleware\HierarchicalPermissionsMiddleware;
use App\Http\Middleware\LumenApiMiddleware;
use App\Http\Middleware\OwnerDashboardMiddleware;
use App\Http\Middleware\OwnerDashboardSelectionMiddleware;
use App\Http\Middleware\PermissionMiddleware;
use App\Http\Middleware\PermissionOrGroupMiddleware;
use App\Http\Middleware\PreventRequestsDuringMaintenance;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\TrimStrings;
use App\Http\Middleware\TrustProxies;
use App\Http\Middleware\UpdateLastActivityAtMiddleware;
use App\Http\Middleware\VerifyCsrfToken;
use App\Http\Middleware\VoipMiddleware;
use Fruitcake\Cors\HandleCors;
use Illuminate\Auth\Middleware\AuthenticateWithBasicAuth;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Foundation\Http\Kernel as HttpKernel;
use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull;
use Illuminate\Foundation\Http\Middleware\ValidatePostSize;
use Illuminate\Http\Middleware\SetCacheHeaders;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Routing\Middleware\ValidateSignature;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        // \App\Http\Middleware\TrustHosts::class,
        TrustProxies::class,
        HandleCors::class,
        PreventRequestsDuringMaintenance::class,
        ValidatePostSize::class,
        TrimStrings::class,
        ConvertEmptyStringsToNull::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            EncryptCookies::class,
            AddQueuedCookiesToResponse::class,
            StartSession::class,
//            \Illuminate\Session\Middleware\AuthenticateSession::class,
            ShareErrorsFromSession::class,
            VerifyCsrfToken::class,
            SubstituteBindings::class,
            UpdateLastActivityAtMiddleware::class,
        ],

        'api' => [
            'throttle:api',
            SubstituteBindings::class,
        ],

        'sanctum-api' => [
//            EnsureFrontendRequestsAreStateful::class, // this is only for spa with cookie auth
            'throttle:api',
            SubstituteBindings::class,
        ],
    ];

    protected $routeMiddleware = [
        'auth' => Authenticate::class,
        'auth.basic' => AuthenticateWithBasicAuth::class,
        'cache.headers' => SetCacheHeaders::class,
        'can' => Authorize::class,
        'guest' => RedirectIfAuthenticated::class,
        'password.confirm' => RequirePassword::class,
        'signed' => ValidateSignature::class,
        'throttle' => ThrottleRequests::class,
        'verified' => EnsureEmailIsVerified::class,

        'OwnerDashboardSelection' => OwnerDashboardSelectionMiddleware::class,
        'OwnerDashboard' => OwnerDashboardMiddleware::class,
        'AgricultureDashboard' => AgricultureDashboardMiddleware::class,
        'AdminDashboard' => AdminDashboardMiddleware::class,
        'CompanyDashboard' => CompanyDashboardMiddleware::class,
        'Developer' => DeveloperDashboardMiddleware::class,
        'AgentDashboard' => AgentDashboardMiddleware::class,

        'voip' => VoipMiddleware::class,
        'lumen' => LumenApiMiddleware::class,

        'permissions' => PermissionMiddleware::class,
        'groups' => GroupMiddleware::class,
        'permissionOrGroup' => PermissionOrGroupMiddleware::class,
        'hierarchical_permissions' => HierarchicalPermissionsMiddleware::class
    ];
}
