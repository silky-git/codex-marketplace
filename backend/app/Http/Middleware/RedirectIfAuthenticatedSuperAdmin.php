<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

use Illuminate\Http\Request;

class RedirectIfAuthenticatedSuperAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  ...$guards
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        if (auth()->guard('admin')->check()) {
            $locale=admin()->locale??'en-US';
            app()->setLocale($locale);
            return $next($request);
        }
        return redirect('auth/login-admin');
    }
}
