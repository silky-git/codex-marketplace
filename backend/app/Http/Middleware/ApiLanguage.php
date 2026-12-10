<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiLanguage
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
        $allowedLanguages = language()->allowed();

        $language =$request->header('X-DEFAULT-LANG');

        if ($language && array_key_exists($language, $allowedLanguages))
            app()->setLocale($language);
        else
            app()->setLocale('en-GB');

        return $next($request);
    }
}
