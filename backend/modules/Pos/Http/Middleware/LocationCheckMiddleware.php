<?php

namespace Modules\Pos\Http\Middleware;

use Auth;
use Closure;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\Inventory\Exceptions\LocationCheckException;
use Modules\Inventory\Models\Warehouse;
use Modules\Pos\Models\CashRegister;

class LocationCheckMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (in_array((bool)setting('pos.warehouse.warehouse_tacking_login', 0), [1, true])) {
            $warehouse_id = null;
            if ($request->get('warehouse_id') || CashRegister::getCurrentShift()) {
                $warehouse_id = $request->get('warehouse_id') ?? optional(CashRegister::getCurrentShift())->warehouse_id;
            }
            $warehouse = Warehouse::find($warehouse_id);
            if (!$warehouse)
                throw LocationCheckException::message(__('Not Found Warehouse'), 404);

            // Warehouse coordinates
            $warehouseLat = $warehouse->latitude;
            $warehouseLon = $warehouse->longitude;
            $warehouseRadius = $warehouse->coverage_rang; // Assume coverage radius of 5 kilometers

            // User coordinates
            $user = explode(',', $request->header('x-location'));

            if (!($user && count($user) == 2))
                throw LocationCheckException::message(__('pos::settings.warehouse.no_location'), 430);

            if (!$this->inRange($warehouseLat, $warehouseLon, $user[0], $user[1], $warehouseRadius)) {
                throw LocationCheckException::message(__('pos::settings.warehouse.out_of_range'), 431);
            }
        }
        return $next($request);

    }

    private function inRange($warehouseLat, $warehouseLon, $userLat, $userLon, $warehouseRadius): bool
    {
        $earthRadius = 6371; // Radius of the Earth in kilometers

        $dLat = deg2rad($userLat - $warehouseLat);
        $dLon = deg2rad($userLon - $warehouseLon);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($warehouseLat)) * cos(deg2rad($userLat)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;

        return $distance <= $warehouseRadius;
    }
}
