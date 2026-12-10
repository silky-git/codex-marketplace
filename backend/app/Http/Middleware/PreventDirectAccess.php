<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PreventDirectAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {

        if (in_array(company_id(),explode(",", env("ZATCA_DISABLE_COMPANY_IDS","0")))) {
            return $next($request);
        }
        // Check if the request is for the edit or delete methods
        if ($request->is('*edit') || $request->is('*delete')) {

            flash(trans("general.zatca_warning"))->error()->important();

            return redirect()->back();
        }

        return $next($request);
    }
}
