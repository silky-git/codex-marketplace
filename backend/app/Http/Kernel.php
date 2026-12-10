<?php

namespace App\Http;

use App\Http\Middleware\Subscription;
use App\Http\Middleware\IsBusiness;
use Illuminate\Foundation\Http\Kernel as HttpKernel;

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
        \App\Http\Middleware\TrustHosts::class,
        \App\Http\Middleware\TrustProxies::class,
        \Fruitcake\Cors\HandleCors::class,
        \Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            'cookies.encrypt',
            'cookies.response',
            'session.start',
            // 'session.auth',
            'session.errors',
            'csrf',
            'install.redirect',
            'header.x',
            'language',
            'firewall.all',
        ],

        'install' => [
            'web',
            'install.can',
        ],

        'api' => [
            'auth:api',
            'auth.disabled',
            'throttle:api',
            // 'permission:read-api',
            'company.identify',
            'bindings',
            'read.only',
            'language',
            'setUserAgent',
            'firewall.all',

        ],

        'common' => [
            'web',
            'company.identify',
            'bindings',
            'read.only',
            'wizard.redirect',
        ],

        'guest' => [
            'web',
            'auth.redirect',
            'read.only',
        ],

        'admin' => [
            'web',
            'auth',
            'auth.disabled',
            'company.identify',
            'bindings',
            'read.only',
            'wizard.redirect',
            'menu.admin',
            'permission:read-admin-panel',
            '2fa',
        ],
        'superAdmin' => [
            'web',
            // 'auth',
            'auth.redirect.super.admin',
            'auth.disabled',
            'menu.portal',
            'read.only',
        ],
        'operator' => [
            'web',
            'auth:operator',
            'operator.redirect.kpi',
            'auth.disabled',
            'read.only',
        ],
        'operator-api' =>[
            'api-language',
        ],

        'wizard' => [
            'web',
            'auth',
            'auth.disabled',
            'company.identify',
            'bindings',
            'read.only',
            'permission:read-admin-panel',
        ],

        'portal' => [
            'web',
            'auth',
            'auth.disabled',
            'company.identify',
            'bindings',
            'read.only',
            'menu.portal',
            'permission:read-client-portal',
            '2fa',
        ],

        'preview' => [
            'web',
            'auth',
            'auth.disabled',
            'company.identify',
            'bindings',
            'read.only',
            'permission:read-admin-panel',
        ],

        'signed' => [
            'cookies.encrypt',
            'cookies.response',
            'session.start',
            'session.errors',
            'csrf',
            'signature',
            'company.identify',
            'bindings',
            'read.only',
            'header.x',
            'language',
            'firewall.all',
        ],

        'import' => [
            'throttle:import',
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        // Laravel
        'auth' => \App\Http\Middleware\Authenticate::class,
        //'authSuperAdmin' => \App\Http\Middleware\AuthenticateSuperAdmin::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'bindings' => \Illuminate\Routing\Middleware\SubstituteBindings::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'cookies.encrypt' => \App\Http\Middleware\EncryptCookies::class,
        'cookies.response' => \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        'csrf' => \App\Http\Middleware\VerifyCsrfToken::class,
        'session.auth' => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'session.errors' => \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        'session.start' => \Illuminate\Session\Middleware\StartSession::class,
        '2fa' => \App\Http\Middleware\Check2FA::class,
        //'signature' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'signature' => \App\Http\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

        // Akaunting
        'api.key' => \App\Http\Middleware\RedirectIfNoApiKey::class,
        'api.key.url' => \App\Http\Middleware\RedirectIfApiKeyInUrl::class,
        'auth.basic.once' => \App\Http\Middleware\AuthenticateOnceWithBasicAuth::class,
        'auth.disabled' => \App\Http\Middleware\LogoutIfUserDisabled::class,
        'auth.redirect' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'auth.redirect.super.admin' => \App\Http\Middleware\RedirectIfAuthenticatedSuperAdmin::class,
        'operator.redirect.kpi' => \App\Http\Middleware\RedirectIfAuthenticatedOperator::class,
        'operator.redirect' => \App\Http\Middleware\RedirectIfOperator::class,
        'company.identify' => \App\Http\Middleware\IdentifyCompany::class,
        'dropzone' => \App\Http\Middleware\Dropzone::class,
        'header.x' => \App\Http\Middleware\AddXHeader::class,
        'menu.admin' => \App\Http\Middleware\AdminMenu::class,
        'menu.portal' => \App\Http\Middleware\PortalMenu::class,
        'date.format' => \App\Http\Middleware\DateFormat::class,
        'install.can' => \App\Http\Middleware\CanInstall::class,
        'install.redirect' => \App\Http\Middleware\RedirectIfNotInstalled::class,
        'money' => \App\Http\Middleware\Money::class,
        'read.only' => \App\Http\Middleware\CheckForReadOnlyMode::class,
        'wizard.redirect' => \App\Http\Middleware\RedirectIfWizardNotCompleted::class,
        'api-language' => \App\Http\Middleware\ApiLanguage::class,
        'operator.permission' => \App\Http\Middleware\OperatorPermissionMiddleware::class,


        // Vendor
        'ability' => \Laratrust\Middleware\LaratrustAbility::class,
        'role' => \Laratrust\Middleware\LaratrustRole::class,
        'permission' => \Laratrust\Middleware\LaratrustPermission::class,
        "subscription" => Subscription::class,
        'setUserAgent' => \App\Http\Middleware\SetUserAgent::class,
        'register-close' => \Modules\Pos\Http\Middleware\RegisterCloseMiddleware::class,
        'location-check' => \Modules\Pos\Http\Middleware\LocationCheckMiddleware::class,
        'is-business' => IsBusiness::class,

        'preventDirectAccess' => \App\Http\Middleware\PreventDirectAccess::class,

        'check.device.access' => \App\Http\Middleware\CheckDeviceAccess::class,

        'check.device.limit' => \App\Http\Middleware\CheckCompanyDeviceLimit::class,
        'ensure.api.token' => \App\Http\Middleware\EnsureBearerToken::class,
        'allow.only.partners.ip' => \App\Http\Middleware\AllowOnlyPartnerDomain::class,
        'token.login.marketplace' => \App\Http\Middleware\TokenLoginMarketplace::class,

    ];

    /**
     * The priority-sorted list of middleware.
     *
     * This forces non-global middleware to always be in the given order.
     *
     * @var array
     */
    protected $middlewarePriority = [
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\Authenticate::class,
        \Illuminate\Routing\Middleware\ThrottleRequests::class,
        \Illuminate\Session\Middleware\AuthenticateSession::class,
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
        \Illuminate\Auth\Middleware\Authorize::class,
    ];
}
