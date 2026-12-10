<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Http\Request;

class RedirectIfAuthenticatedOperator
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  ...$guards
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {

        if (!auth()->guard('operator')->check()) {

            return redirect(route('kpi.login.create'));
        }
        
        return $next($request);
    }
}
