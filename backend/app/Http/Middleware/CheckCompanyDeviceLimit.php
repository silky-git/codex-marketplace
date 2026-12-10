<?php

namespace App\Http\Middleware;

use App\Models\UserAllowedDevice;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CheckCompanyDeviceLimit
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param  Closure  $next
     * @return JsonResponse|mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->has('devices')) {
            return $next($request);
        }

        $devices = $request->get('devices');
        $company = company();
        $subscriptionFeatures = $this->getSubscriptionFeatures($company->subscription);
        $extraSubscriptionFeatures = $this->getSubscriptionFeatures($company->extraSubscription);

        foreach ($devices as $device) {
            $device = $device['device_type'];
            $deviceLimit = $this->getDeviceLimit($device, $subscriptionFeatures, $extraSubscriptionFeatures);

            // Skip validation if the device limit is "unlimited"
            if ($this->isUnlimited($deviceLimit)) {
                continue;
            }

            if ($this->hasExceededDeviceLimit($device, $deviceLimit, $request)) {
                $message = "You have reached the limit of {$device} devices.";
                $response['redirect'] = url()->previous();
                $response['message'] = $message;
                flash($message)->error()->important();
                return response()->json($response);
            }
        }

        return $next($request);
    }

    /**
     * Get subscription features as an array.
     *
     * @param  mixed  $subscription
     * @return array
     */
    private function getSubscriptionFeatures($subscription): array
    {
        return json_decode($subscription?->features, true) ?? [];
    }

    /**
     * Calculate the device limit for a given device.
     *
     * @param  string  $device
     * @param  array  $subscriptionFeatures
     * @param  array  $extraSubscriptionFeatures
     * @return int|string
     */
    private function getDeviceLimit(string $device, array $subscriptionFeatures, array $extraSubscriptionFeatures)
    {
        $baseLimit = $subscriptionFeatures['device_limits'][$device] ?? 0;
        $extraLimit = $extraSubscriptionFeatures['device_limits'][$device] ?? 0;

        // If either limit is "unlimited," the total limit is "unlimited"
        if ($this->isUnlimited($baseLimit) || $this->isUnlimited($extraLimit)) {
            return 'unlimited';
        }

        // Otherwise, return the sum of the limits
        return (int)$baseLimit + (int)$extraLimit;
    }

    /**
     * Check if the device limit is "unlimited."
     *
     * @param  int|string  $deviceLimit
     * @return bool
     */
    private function isUnlimited($deviceLimit): bool
    {
        return $deviceLimit === 'unlimited';
    }

    /**
     * Check if the company has exceeded the device limit.
     *
     * @param  string  $device
     * @param  int  $deviceLimit
     * @param  Request  $request
     * @return bool
     */
    private function hasExceededDeviceLimit(string $device, int $deviceLimit, Request $request): bool
    {
        $userId = $request->route("user")?->id;

        // Get the count of devices of the same type already associated with the company
        $existingDeviceCount = UserAllowedDevice::where('device_type', $device)
            ->where('company_id', company()->id);

        // Exclude the current user's devices from the count since they are included in the request data.
        if (isset($userId)) {
            $existingDeviceCount = $existingDeviceCount->where('user_id', "!=", $userId);
        }

        $existingDeviceCount = $existingDeviceCount->count();

        // Get the count of devices of the same type in the current request
        $requestDeviceCount = collect($request->get('devices'))
            ->where('device_type', $device)
            ->count();

        return ($existingDeviceCount + $requestDeviceCount) > $deviceLimit;
    }
}
