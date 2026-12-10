<?php

namespace Modules\Warehouse\Http\Controllers;

use App\Abstracts\Http\Controller;
use Exception;
use Illuminate\Http\Response;
use Modules\Inventory\Models\Warehouse;
use Modules\Warehouse\Http\Requests\ZoneRequest;
use Modules\Warehouse\Jobs\Zones\CreateZone;
use Modules\Warehouse\Jobs\Zones\DeleteZone;
use Modules\Warehouse\Jobs\Zones\UpdateZone;
use Modules\Warehouse\Models\WarehouseRack;
use Modules\Warehouse\Models\WarehouseZone;

class Zones extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $search = request('search');

        $query = WarehouseZone::with('warehouse');

        if ($search && !empty(trim($search))) {
            $query->searchArabic($search);
        }

        $query->orderBy('name', 'asc');

        $zones = $query->paginate((int) request()->get('limit', setting('default.list_limit', '25')));

        return $this->response('warehouse::zones.index', compact('zones'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('warehouse::zones.create', ['warehouses' => $this->getWarehosues()]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ZoneRequest $request
     * @return Response
     */
    public function store(ZoneRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateZone($request));

        if ($response['success']) {
            $response['redirect'] = route('warehouse.zones.index', $response['data']->id);

            $message = trans('messages.success.added', ['type' => trans_choice('warehouse::zones.name', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('warehouse.zones.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('warehouse::zones.show', [
            'zone' => WarehouseZone::findById($id)->load('warehouse', 'shelves'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $zone = WarehouseZone::findById($id)->load('warehouse');
        $warehouses = $this->getWarehosues();

        return view('warehouse::zones.edit', compact('zone', 'warehouses'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param ZoneRequest $request
     * @param int $id
     * @return Response
     */
    public function update(ZoneRequest $request, $id)
    {
        $zone = WarehouseZone::findById($id);
        $response = $this->ajaxDispatch(new UpdateZone($zone, $request));

        if ($response['success']) {
            $response['redirect'] = route('warehouse.zones.index');

            $message = trans('messages.success.updated', ['type' => $zone->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('warehouse.zones.edit', $zone->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $zone = WarehouseZone::findById($id);

        $response = $this->ajaxDispatch(new DeleteZone($zone));

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $zone->name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }
        $response['redirect'] = route('warehouse.zones.index');

        return response()->json($response);
    }

    protected function getWarehosues()
    {
        return Warehouse::enabled()->pluck('name', 'id');
    }

    /**
     * get specific warehouse zones.
     *
     * @param int $warehouseId
     * @return Response
     */
    public function getWarehouseZones($warehouseId)
    {
        $Warehousezones =  WarehouseZone::where('warehouse_id', $warehouseId)->pluck('name', 'id');
        return response()->json($Warehousezones);
    }

    /**
     * get specific zone racks.
     *
     * @param int $zoneId
     * @return Response
     */
    public function getZoneRacks($zoneId)
    {
        $racks =  WarehouseRack::where('zone_id', $zoneId)->pluck('code', 'id');
        return response()->json($racks);
    }
}
