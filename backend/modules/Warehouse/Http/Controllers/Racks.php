<?php

namespace Modules\Warehouse\Http\Controllers;

use App\Abstracts\Http\Controller;
use Exception;
use Illuminate\Http\Response;
use Modules\Inventory\Models\Warehouse;
use Modules\Warehouse\Http\Requests\RackRequest;
use Modules\Warehouse\Jobs\Racks\CreateRack;
use Modules\Warehouse\Jobs\Racks\DeleteRack;
use Modules\Warehouse\Jobs\Racks\UpdateRack;
use Modules\Warehouse\Models\WarehouseRack;
use Modules\Warehouse\Models\WarehouseZone;

class Racks extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
{
    $search = request('search');

    $query = WarehouseRack::with('warehouse');

    if ($search && !empty(trim($search))) {
        $query->where(function($q) use ($search) {
            $q->searchArabic($search);

            $q->orWhereHas('warehouse', function($warehouseQuery) use ($search) {
                $warehouseQuery->where(function($wq) use ($search) {
                    $wq->whereRaw('JSON_UNQUOTE(JSON_EXTRACT(name, "$.\\"ar-SA\\"")) LIKE ?', ['%' . $search . '%'])
                       ->orWhereRaw('JSON_UNQUOTE(JSON_EXTRACT(name, "$.\\"en-GB\\"")) LIKE ?', ['%' . $search . '%'])
                       ->orWhereRaw('JSON_UNQUOTE(JSON_EXTRACT(name, "$.\\"ko-KR\\"")) LIKE ?', ['%' . $search . '%']);
                });
            });
        });
    }

    $query->orderBy('code', 'asc');

    $racks = $query->paginate((int) request()->get('limit', setting('default.list_limit', '25')));

    return $this->response('warehouse::racks.index', compact('racks'));
}

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $warehouses = $this->getWarehosues();
        $zones      = $this->getZones();

        return view('warehouse::racks.create', ['warehouses' => $warehouses, 'zones' => $zones]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param RackRequest $request
     * @return Response
     */
    public function store(RackRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateRack($request));

        if ($response['success']) {
            $response['redirect'] = route('warehouse.racks.index', $response['data']->id);

            $message = trans('messages.success.added', ['type' => trans_choice('warehouse::racks.name', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('warehouse.racks.create');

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
        return view('warehouse::racks.show', [
            'rack' => WarehouseRack::findById($id)->load('warehouse', 'zone'),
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
        $rack = WarehouseRack::findById($id)->load('warehouse', 'zone');
        $warehouses = $this->getWarehosues();
        $zones      = $this->getZones();

        return view('warehouse::racks.edit', compact('rack', 'warehouses', 'zones'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param RackRequest $request
     * @param int $id
     * @return Response
     */
    public function update(RackRequest $request, $id)
    {
        $rack = WarehouseRack::findById($id);
        $response = $this->ajaxDispatch(new UpdateRack($rack, $request));

        if ($response['success']) {
            $response['redirect'] = route('warehouse.racks.index');

            $message = trans('messages.success.updated', ['type' => $rack->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('warehouse.racks.edit', $rack->id);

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
        $rack = WarehouseRack::findById($id);

        $response = $this->ajaxDispatch(new DeleteRack($rack));

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $rack->name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }
        $response['redirect'] = route('warehouse.racks.index');

        return response()->json($response);
    }

    protected function getWarehosues()
    {
        return Warehouse::enabled()->pluck('name', 'id');
    }

    protected function getZones()
    {
        return WarehouseZone::pluck('name', 'id');
    }
}
