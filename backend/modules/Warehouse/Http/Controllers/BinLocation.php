<?php

namespace Modules\Warehouse\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Http\Requests\Common\Import as ImportRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Warehouse\Exports\ExportBinLocation;
use Modules\Warehouse\Http\Requests\BinLocationRequest;
use Modules\Warehouse\Imports\ImportBinLocations;
use Modules\Warehouse\Jobs\BinLocations\CreateBinLocation;
use Modules\Warehouse\Jobs\BinLocations\DeleteBinLocation;
use Modules\Warehouse\Jobs\BinLocations\UpdateBinLocation;
use Modules\Warehouse\Models\BinLocation as Bin;
use Modules\Warehouse\Models\WarehouseShelve;
use Modules\Warehouse\Traits\Barcode;

class BinLocation extends Controller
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

    $query = Bin::with('shelve', 'warehouse');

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

    $binLocations = $query->paginate((int) request()->get('limit', setting('default.list_limit', '25')));

    return $this->response('warehouse::binLocations.index', compact('binLocations'));
}

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {

        return view('warehouse::binLocations.create', ['shelves' => []]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param BinLocationRequest $request
     * @return Response
     */
    public function store(BinLocationRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateBinLocation($request));

        if ($response['success']) {
            $response['redirect'] = route('warehouse.bin-locations.index');

            $message = trans('messages.success.added', ['type' => trans_choice('warehouse::binLocations.name', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('warehouse.bin-locations.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the specified resource.
     *
     * @param Bin $binLocation
     * @return Response
     */
    public function show(Bin $binLocation)
    {
        return view('warehouse::binLocations.show',
            [
                'binLocation' => $binLocation->load('shelve','items','warehouse'),
                'barcode' => $this->getBarcode($binLocation, 'bin-locations'),
            ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Bin $binLocation
     * @return Response
     */
    public function edit(Bin $binLocation)
    {
        $shelves = $this->getShelves();
        return view('warehouse::binLocations.edit', compact('shelves', 'binLocation'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param  Bin $binLocation
     * @return Response
     */
    public function update(BinLocationRequest $request, Bin $binLocation)
    {
        $response = $this->ajaxDispatch(new UpdateBinLocation($binLocation, $request));

        if ($response['success']) {

            $response['redirect'] = route('warehouse.bin-locations.index');
            $message = trans('messages.success.updated', ['type' => $binLocation->code]);
            flash($message)->success();

        } else {

            $response['redirect'] = route('warehouse.bin-locations.edit', $binLocation->id);
            $message = $response['message'];
            flash($message)->error()->important();

        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Bin $binLocation
     * @return Response
     */
    public function destroy(Bin $binLocation)
    {

        $response = $this->ajaxDispatch(new DeleteBinLocation($binLocation));

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $binLocation->code]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }
        $response['redirect'] = route('warehouse.bin-locations.index');

        return response()->json($response);
    }

    public function import(ImportRequest $request)
    {
        $response = $this->importExcel(new ImportBinLocations, $request, trans_choice('warehouse::shelves.name', 2));

        if ($response['success']) {
            $response['redirect'] = route('warehouse.bin-locations.index');
            flash($response['message'])->success();
        } else {
            $response['redirect'] = route('import.create', ['warehouse', 'bin-locations']);
            flash($response['message'])->error()->important();
        }

        return response()->json($response);
    }

    public function export()
    {
        return $this->exportExcel(new ExportBinLocation, trans_choice('warehouse::binLocations.name', 2));
    }

    /**
     * Print the barcode.
     *
     * @param  Bin $binLocation
     *
     * @return Response
     */
    public function printBarcode(Bin $binLocation)
    {
        $view = view('warehouse::partials.print_barcode', ['item' => $binLocation, 'barcode' => $this->getBarcode($binLocation, 'bin-locations')]);
        return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');

    }

    protected function getShelves()
    {
        return WarehouseShelve::all()->pluck('code', 'id');
    }

    public function getShelvesByWarehouse($warehouseId)
    {
        $shelves = WarehouseShelve::where('warehouse_id', $warehouseId)
                                 ->get()
                                 ->pluck('code', 'id');

        return response()->json([
            'data' => $shelves
        ]);
    }
}
