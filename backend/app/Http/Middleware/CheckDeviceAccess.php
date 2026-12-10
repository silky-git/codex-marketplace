<?php

namespace App\Http\Middleware;

use App\Enums\DeviceType;
use App\Models\Auth\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDeviceAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next): Response
    {
        $deviceId = $request->header('device-id');
        $deviceType = $request->header('device-type') ?? DeviceType::Web->value;
      
        $user = auth()->user();

        if (!$user && $request->has('email')) {
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json(['message' => 'Invalid credentials.'], 401);
            }
        }
        
        if ($user->allowedDevices()->withoutGlobalScopes()->exists() && $deviceType) {
            $userDevices = $user->allowedDevices()->withoutGlobalScopes()->where('device_type', $deviceType);

            if ($deviceType != DeviceType::Web->value) {
                $userDevices = $userDevices->where('device_id', $deviceId);
            }

            $hasAccess = $userDevices->exists();
            if (!$hasAccess) {
                return response()->json(['message' => 'Access to this device is not allowed.'], 403);
            }
        }

        return $next($request);
    }
}
