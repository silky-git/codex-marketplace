<?php

namespace Modules\Inventory\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Traits\Currencies;
use Modules\Inventory\Models\Warehouse;
use Modules\Inventory\Jobs\Warehouses\CreateWarehouse;
use Modules\Inventory\Jobs\Warehouses\DeleteWarehouse;
use Modules\Inventory\Jobs\Warehouses\UpdateWarehouse;
use App\Http\Requests\Common\Import as ImportRequest;
use App\Models\Auth\User;
use Modules\Inventory\Http\Requests\Warehouse as Request;
use Modules\Inventory\Exports\Warehouses\Warehouses as Export;
use Modules\Inventory\Exports\Show\Warehouses\Show as ExportShow;
use Modules\Inventory\Exports\Show\Warehouses\Stock as ExportStock;
use Modules\Inventory\Exports\Show\Warehouses\Histories as ExportHistories;
use Modules\Inventory\Imports\Warehouses\Warehouses as Import;
use Modules\Pos\Models\CashRegister;
use App\Models\Setting\Category;
use Illuminate\Support\Str;

class Warehouses extends Controller
{
    use Currencies;

    public function __construct()
    {
        $this->middleware('subscription')->only('create', 'store', 'import');
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
{
    $search = request('search');
    $query = Warehouse::query(); 

    $query->with(['sub_warehouses', 'parentWarehouse']);

    if ($search && !empty(trim($search))) {
        
        $cleanSearch = trim($search, ' "\'');
        $lowerCleanSearch = strtolower($cleanSearch); 

        $isFilterCommand = Str::contains($cleanSearch, ':'); 

        if (!$isFilterCommand) {
            
            $query->where(function($q) use ($lowerCleanSearch) {
                $q->whereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', ['%' . $lowerCleanSearch . '%'])
                  ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', ['%' . $lowerCleanSearch . '%'])
                  ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ko-KR\""))) LIKE ?', ['%' . $lowerCleanSearch . '%'])
                  
                  ->orWhere('email', 'LIKE', '%' . $lowerCleanSearch . '%')
                  ->orWhere('phone', 'LIKE', '%' . $lowerCleanSearch . '%')
                  ->orWhere('city', 'LIKE', '%' . $lowerCleanSearch . '%')
                  ->orWhere('state', 'LIKE', '%' . $lowerCleanSearch . '%')
                  ->orWhere('country', 'LIKE', '%' . $lowerCleanSearch . '%')
                  ->orWhere('zip_code', 'LIKE', '%' . $lowerCleanSearch . '%');
            });
        }
    }
    
    if (request()->has('dropdown') || request()->ajax()) {
        $warehouses = $query->get();
    } else {
        $warehouses = $query->paginate(); 
    }
    
    return $this->response('inventory::warehouses.index', compact('warehouses'));
}

    /**
     * Show the form for viewing the specified resource.
     *
     * @return Response
     */
    public function show(Warehouse $warehouse)
    {
        $total_stock = $total_expense = $total_income = 0;

        foreach ($warehouse->items as $key => $inventory_item) {
            $total_stock += $inventory_item->opening_stock;
        }

        $document_histories = $warehouse->histories->where('type_type', 'App\Models\Document\DocumentItem');

        foreach ($document_histories as $history) {
            $document_item = $history->document_item;

            if ($document_item && $document_item->type == 'invoice') {
                $total_income += $this->convertToDefault($document_item->total, $document_item->document->currency_code, $document_item->document->currency_rate);
            } else if ($document_item && $document_item->type == 'bill') {
                $total_expense += $this->convertToDefault($document_item->total, $document_item->document->currency_code, $document_item->document->currency_rate);
            }
        }

        return view('inventory::warehouses.show', compact('warehouse', 'total_stock', 'total_expense', 'total_income'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $warehouses = Warehouse::enabled()->with('sub_warehouses')->whereNull('parent_id')->get();

        $users = company()->users()->pluck('name', 'id');
        $key = array_search(trans('general.na'), collect($users)->toArray());
        if ($key !== false) {
            unset($users[$key]);
        }
        return view('inventory::warehouses.create', compact('users', 'warehouses'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $response = $this->ajaxDispatch(new CreateWarehouse($request));

        if ($response['success']) {
            $response['redirect'] = route('inventory.warehouses.index');

            $message = trans('messages.success.added', ['type' => trans_choice('inventory::general.warehouses', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.warehouses.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Duplicate the specified resource.
     *
     * @param  Warehouse  $warehouse
     *
     * @return Response
     */
    public function duplicate(Warehouse $warehouse)
    {
        $clone = $warehouse->duplicate();

        $message = trans('messages.success.duplicated', ['type' => trans_choice('inventory::general.warehouses', 1)]);

        flash($message)->success();

        return redirect()->route('inventory.warehouses.edit', $clone->id);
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
        $response = $this->importExcel(new Import, $request, trans_choice('inventory::general.warehouses', 2));

        if ($response['success']) {
            $response['redirect'] = route('inventory.warehouses.index');

            flash($response['message'])->success();
        } else {
            $response['redirect'] = route('import.create', ['inventory', 'warehouses']);

            flash($response['message'])->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Warehouse  $warehouse
     *
     * @return Response
     */
    public function edit(Warehouse $warehouse)
    {
        $warehouses = Warehouse::enabled()->with('sub_warehouses')->whereNull('parent_id')->get();

        $users = company()->users()->pluck('name', 'id');
        $key = array_search(trans('general.na'), collect($users)->toArray());
        if ($key !== false) {
            unset($users[$key]);
        }

        $warehouse->user_ids = $warehouse->users()->pluck('id');

        return view('inventory::warehouses.edit', compact('warehouses', 'warehouse', 'users'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Warehouse  $warehouse
     * @param  Request  $request
     *
     * @return Response
     */
    public function update(Warehouse $warehouse, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateWarehouse($warehouse, $request));

        if ($response['success']) {
            $response['redirect'] = route('inventory.warehouses.index');

            $message = trans('messages.success.updated', ['type' => $warehouse->name]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.warehouses.edit', $warehouse->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Enable the specified resource.
     *
     * @param  Warehouse  $warehouse
     *
     * @return Response
     */
    public function enable(Warehouse $warehouse)
    {
        $response = $this->ajaxDispatch(new UpdateWarehouse($warehouse, request()->merge(['enabled' => 1])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.enabled', ['type' => $warehouse->name]);
        }

        return response()->json($response);
    }

    /**
     * Disable the specified resource.
     *
     * @param  Warehouse  $warehouse
     *
     * @return Response
     */
    public function disable(Warehouse $warehouse)
    {
        $response = $this->ajaxDispatch(new UpdateWarehouse($warehouse, request()->merge(['enabled' => 0])));

        if ($response['success']) {
            $response['message'] = trans('messages.success.disabled', ['type' => $warehouse->name]);
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Warehouse  $warehouse
     *
     * @return Response
     */
    public function destroy(Warehouse $warehouse)
    {
        $default_warehouse = setting('inventory.default_warehouse');

        if ($default_warehouse == $warehouse->id) {

            $message =  trans('inventory::warehouses.default_warehouse_delete');

            flash($message)->error()->important();
        } else {
            $response = $this->ajaxDispatch(new DeleteWarehouse($warehouse));

            if ($response['success']) {
                $message = trans('messages.success.deleted', ['type' => $warehouse->name]);

                flash($message)->success();
            } else {
                $message = $response['message'];

                flash($message)->error()->important();
            }
        }

        $response['redirect'] = route('inventory.warehouses.index');

        return response()->json($response);
    }

    /**
     * Export the specified resource.
     *
     * @return Response
     */
    public function export()
    {
        return $this->exportExcel(new Export, trans_choice('inventory::general.warehouses', 2));
    }

    /**
     * Export the specified resource.
     *
     * @return Response
     */
    public function exportStock()
    {
        return $this->exportExcel(new ExportStock, trans_choice('inventory::general.warehouses', 2) . ' ' . trans('inventory::general.stock'));
    }

    /**
     * Export the specified resource.
     *
     * @return Response
     */
    public function exportHistory()
    {
        return $this->exportExcel(new ExportHistories, trans_choice('inventory::general.warehouses', 2) . ' ' . trans_choice('inventory::general.histories', 2),);
    }

    /**
     * Export the specified resource.
     *
     * @return Response
     */
    public function exportShow()
    {
        return $this->exportExcel(new ExportShow, trans_choice('inventory::general.warehouses', 2) . ' ' . trans('general.show'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function getAllForSelection()
    {
        $warehouses = Warehouse::select('id', 'name', 'company_id')
            ->withoutGlobalScope('users')
            ->collect();

        return response(['data' => $warehouses]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function getAllUsersSelection()
    {
        $users = Warehouse::select('id', 'name')->collect();

        return response(['data' => $users]);
    }
}
