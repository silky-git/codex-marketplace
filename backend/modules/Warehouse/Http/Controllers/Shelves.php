<?php

namespace Modules\Warehouse\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Http\Requests\Common\Import as ImportRequest;
use Illuminate\Http\Response;
use Modules\Inventory\Models\Warehouse;
use Modules\Warehouse\Exports\ExportShelves;
use Modules\Warehouse\Http\Requests\ShelveRequest;
use Modules\Warehouse\Imports\ImportShelves;
use Modules\Warehouse\Jobs\Shelves\CreateShelve;
use Modules\Warehouse\Jobs\Shelves\DeleteShelve;
use Modules\Warehouse\Jobs\Shelves\UpdateShelve;
use Modules\Warehouse\Models\WarehouseRack;
use Modules\Warehouse\Models\WarehouseShelve;
use Modules\Warehouse\Models\WarehouseZone;
use Modules\Warehouse\Traits\Barcode;

class Shelves extends Controller
{
    use Barcode;
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $search = request('search');

        $query = WarehouseShelve::with('zone');

        if ($search && !empty(trim($search))) {
            $query->searchArabic($search);
        }

        $query->orderBy('code', 'asc');

        $shelves = $query->paginate((int) request()->get('limit', setting('default.list_limit', '25')));

        return $this->response('warehouse::shelves.index', compact('shelves'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('warehouse::shelves.create', ['warehouses' => $this->getWarehosues(), 'zones' => $this->getZones(), 'racks' => $this->getRacks()]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ShelveRequest $request
     * @return Response
     */
    public function store(ShelveRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateShelve($request));

        if ($response['success']) {
            $response['redirect'] = route('warehouse.shelves.index', $response['data']->id);

            $message = trans('messages.success.added', ['type' => trans_choice('warehouse::shelves.name', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('warehouse.shelves.create');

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
        $shelve = WarehouseShelve::findById($id)->load('zone');
        $barcode = $this->getBarcode($shelve,'shelves');

        return view('warehouse::shelves.show', compact('shelve', 'barcode'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $shelve     = WarehouseShelve::findById($id)->load('zone');
        $warehouses = $this->getWarehosues();
        $zones      = $this->getZones();
        $racks      = $this->getRacks();

        return view('warehouse::shelves.edit', compact('shelve', 'warehouses', 'zones', 'racks'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param ShelveRequest $request
     * @param int $id
     * @return Response
     */
    public function update(ShelveRequest $request, $id)
    {
        $shelve = WarehouseShelve::findById($id);
        $response = $this->ajaxDispatch(new UpdateShelve($shelve, $request));

        if ($response['success']) {
            $response['redirect'] = route('warehouse.shelves.index');

            $message = trans('messages.success.updated', ['type' => $shelve->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('warehouse.shelves.edit', $shelve->id);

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
        $shelve = WarehouseShelve::findById($id);

        $response = $this->ajaxDispatch(new DeleteShelve($shelve));

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $shelve->name]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }
        $response['redirect'] = route('warehouse.shelves.index');

        return response()->json($response);
    }

    /**
     * Import the specified resource.
     *
     * @param  ImportRequest  $request
     *
     * @return Response
     */
    public function import(ImportRequest $request)
    {
        $response = $this->importExcel(new ImportShelves, $request, trans_choice('warehouse::shelves.name', 2));

        if ($response['success']) {
            $response['redirect'] = route('warehouse.shelves.index');

            flash($response['message'])->success();
        } else {
            $response['redirect'] = route('import.create', ['warehouse', 'shelves']);

            flash($response['message'])->error()->important();
        }

        return response()->json($response);
    }

    public function export()
    {
        return $this->exportExcel(new ExportShelves, trans_choice('warehouse::shelves.name', 2));
    }

    /**
     * Print the barcode.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function printBarcode($id)
    {
        $item = WarehouseShelve::findById($id)->load('zone');
        $barcode = $this->getBarcode($item,'shelves');

        $view = view('warehouse::partials.print_barcode', compact('item', 'barcode'));
        return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');

    }

    protected function getWarehosues()
    {
        return Warehouse::enabled()->pluck('name', 'id');
    }

    protected function getZones()
    {
        return WarehouseZone::all()->pluck('code', 'id');
    }

    protected function getRacks()
    {
        return WarehouseRack::all()->pluck('code', 'id');
    }
}
