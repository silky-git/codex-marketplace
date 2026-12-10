<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetUserAgent
{
    /**
     * This middleware sets the $_SERVER['HTTP_USER_AGENT'] value to solve Scribe package issue:
     * Scribe makes https request from CLI hence some missing variales including 'user-agents' which makes
     * 'akaunting/laravel-firewall' consider scribe Malicious and blocks it.
     *  for more info check :accounting-2\vendor\mobiledetect\mobiledetectlib\Mobile_Detect.php setCfHeaders() method
     * and accounting-2\vendor\akaunting\laravel-firewall\src\Middleware\Agent.php  isMalicious() method
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $_SERVER['HTTP_USER_AGENT'] = request()->header('user-agent');
        return $next($request);
    }
}
