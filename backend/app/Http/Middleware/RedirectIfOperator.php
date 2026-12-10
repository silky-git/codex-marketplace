<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectIfOperator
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

        // This is a copy of RedirectIfAuthenticated.php middleware
        // The difference is that we are checking for operator guard and the landing page is different
        // This is applied to guest users to redirect them to the landing page of the if they are logged in as operator
        
        if (auth()->guard('operator')->check()) {

            return redirect(operator()->getLandingPageOfOperator());
        }

        return $next($request);
    }
}
