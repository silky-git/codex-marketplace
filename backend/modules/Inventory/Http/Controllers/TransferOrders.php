<?php

namespace Modules\Inventory\Http\Controllers;

use App\Models\Common\Item;
use App\Models\Common\Company;
use App\Abstracts\Http\Controller;
use Modules\Inventory\Models\Warehouse;
use Modules\Inventory\Models\TransferOrder;
use Illuminate\Http\Request as IlluminateRequest;
use Modules\Inventory\Traits\Inventory as TOrder;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Inventory\Http\Requests\TransferOrder as Request;
use Modules\Inventory\Jobs\TransferOrders\CreateTransferOrder;
use Modules\Inventory\Jobs\TransferOrders\DeleteTransferOrder;
use Modules\Inventory\Jobs\TransferOrders\UpdateTransferOrder;
use Modules\Inventory\Jobs\TransferOrders\TransferOrderCancelled;
use Modules\Inventory\Jobs\TransferOrders\TransferOrderTransferred;
use Modules\Inventory\Jobs\TransferOrders\CreateTransferOrderHistory;
use Modules\Inventory\Models\InventoryItemBatch;
use Illuminate\Support\Str;

class TransferOrders extends Controller
{
    use TOrder;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */

    public function index()
    {
        $transfer_orders = TransferOrder::collect();

            return $this->response('inventory::transfer-orders.index', compact('transfer_orders'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $number = $this->getNextTransferOrderNumber();

        $name = $this->getNextTransferOrderName();

        $warehouses = Warehouse::enabled()->pluck('name', 'id');

        return view('inventory::transfer-orders.create', compact('warehouses', 'number' , 'name'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $response = $this->ajaxDispatch(new CreateTransferOrder($request));

        if ($response['success']) {
            $response['redirect'] = route('inventory.transfer-orders.show', $response['data']->id);

            $message = trans('messages.success.added', ['type' => trans_choice('inventory::general.transfer_orders', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.transfer-orders.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the form for viewing the specified resource.
     *
     * @return Response
     */
    public function show(TransferOrder $transfer_order)
    {
        $logo = $this->getLogo($logo = null);

        return view('inventory::transfer-orders.show', compact('transfer_order', 'logo'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  TransferOrder $transfer_order
     *
     * @return Response
     */
    public function edit(TransferOrder $transfer_order)
    {
        $warehouses = Warehouse::enabled()->pluck('name', 'id');

        $transfer_order_items = $transfer_order->transfer_order_items;

        return view('inventory::transfer-orders.edit', compact('transfer_order', 'transfer_order_items', 'warehouses'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  TransferOrder $transfer_order
     * @param  Request $request
     *
     * @return Response
     */
    public function update(TransferOrder $transfer_order, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateTransferOrder($transfer_order, $request));

        if ($response['success']) {
            $response['redirect'] = route('inventory.transfer-orders.show', $response['data']->id);

            $message = trans('messages.success.updated', ['type' => $transfer_order->transfer_order]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.transfer-orders.edit', $transfer_order->id);

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  TransferOrder $transfer_order
     *
     * @return Response
     */
    public function destroy(TransferOrder $transfer_order)
    {
        $response = $this->ajaxDispatch(new DeleteTransferOrder($transfer_order));

        $response['redirect'] = route('inventory.transfer-orders.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $transfer_order->transfer_order]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function getSourceItem(IlluminateRequest $request)
    {
        $items = [];
        $bin_location = [];

        $warehouses = Warehouse::select('name', 'id')->enabled()->get();
        $destination_warehouses = $warehouses->pluck('name', 'id');
        $current_warehouse = $warehouses->when($request['warehouse_id'],function ($query, $warehouse_id){
            return $query->load('binLocations')->where('id',$warehouse_id);
        })->first();

        if (!empty($request['warehouse_id'])){
            $bin_location = $current_warehouse->binLocations->pluck( 'code','id');
            unset( $destination_warehouses[$request['warehouse_id']]);
        }


        $warehouse_items = InventoryItem::where('warehouse_id', $request['warehouse_id'])
            ->when($request['binLocation'], function ($query) use($request) {
                return $query->where('bin_location_id', $request['binLocation']);
            })
            ->get();

        foreach ($warehouse_items as $warehouse_item) {
            $item = Item::firstWhere('id', $warehouse_item->item_id);

            if (isset($item)) {
                $items[$item->id] = $item->name;
            }
        }

        return response()->json([
            'data' => [
                'items' => $items,
                'destination_warehouses' => $destination_warehouses,
                'binLocation' => $bin_location
            ],
        ]);
    }

    public function getItemQuantity(IlluminateRequest $request)
    {
        $items = [];
        $quantity = InventoryItem::where('warehouse_id', $request['warehouse_id'])->when($request['binLocation'], function ($query) use($request) {
                return $query->where('bin_location_id', $request['binLocation']);
            })->where('item_id', $request['item_id'])->value('opening_stock');
        $batches = InventoryItem::where('item_id', $request['item_id'])
            ->where('warehouse_id', $request['warehouse_id'])
            ->select('batch_id')
            ->whereHas('batch')
            ->with('batch:id,number')
            ->groupBy('batch_id')
            ->get();
            foreach ($batches as $batch) {
                $item = InventoryItemBatch::firstWhere('id', $batch->batch_id);

                if (isset($item)) {
                    $items[$item->id] = $item->number;
                }
            }
        return response()->json(['data' => $quantity, 'batches' => $items]);
    }

    public function ready($transfer_order_id)
    {
        $to = TransferOrder::findOrFail($transfer_order_id);
        $to->status = "ready";
        $to->save();

        $user = user();

        if (empty($user)) {
            $company = Company::find($to->company_id);
            $user = $company->users()->first();
        }

        $history = [
            'company_id'        => company_id(),
            'created_by'        => $user->id,
            'transfer_order_id' => $transfer_order_id,
            'status'            => 'ready'
        ];

        $this->ajaxDispatch(new CreateTransferOrderHistory($history));

        return redirect()->route('inventory.transfer-orders.show', $transfer_order_id);
    }

    public function inTransfer($transfer_order_id)
    {
        $to = TransferOrder::findOrFail($transfer_order_id);
        $to->status = "in_transfer";
        $to->save();


        $user = user();

        if (empty($user)) {
            $company = Company::find($to->company_id);
            $user = $company->users()->first();
        }

        $history = [
            'company_id'        => company_id(),
            'created_by'        => $user->id,
            'transfer_order_id' => $transfer_order_id,
            'status'            => 'in_transfer'
        ];

        $this->ajaxDispatch(new CreateTransferOrderHistory($history));

        return redirect()->route('inventory.transfer-orders.show', $transfer_order_id);
    }

    public function transferred($transfer_order)
    {
        $response = $this->ajaxDispatch(new TransferOrderTransferred($transfer_order));

        if ($response['success']) {
            $message = trans('messages.success.added', ['type' => trans_choice('inventory::general.transfer_orders', 1)]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return redirect()->route('inventory.transfer-orders.show', $transfer_order);
    }

    public function cancelled($transfer_order)
    {
        $response = $this->ajaxDispatch(new TransferOrderCancelled($transfer_order));

        if ($response['success']) {
            $message = trans('messages.success.added', ['type' => trans_choice('inventory::general.transfer_orders', 1)]);

            flash($message)->success();
        } else {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return redirect()->route('inventory.transfer-orders.show', $transfer_order);
    }

    /**
     * Print the transfer order.
     *
     * @param  TransferOrder $transfer_order
     *
     * @return Response
    */
    public function printTransferOrder(TransferOrder $transfer_order)
    {
        $logo = $this->getLogo($logo = null);

        $view = view('inventory::transfer-orders.print', compact('transfer_order', 'logo'));

        return $view->render();

        // return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
    }

    /**
     * Download the PDF file of transfer order.
     *
     * @param  TransferOrder $transfer_order
     *
     * @return Response
     */
    public function pdfTransferOrder(TransferOrder $transfer_order)
    {
        $logo = $this->getLogo($logo = null);

        $html = view('inventory::transfer-orders.print', compact('transfer_order', 'logo'))->render();
       // $html = mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
        require 'vendor/autoload.php';
        $obj = new \ArPHP\I18N\Arabic();
        $p = $obj->arIdentify($html);

        for ($i = count($p)-1; $i >= 0; $i-=2) {
            $arStr   = substr($html, $p[$i-1], $p[$i] - $p[$i-1]);
            $replace =  $obj->utf8Glyphs($arStr);
            $html    = substr_replace($html, $replace, $p[$i-1], $p[$i] - $p[$i-1]);
        }
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($html);

        $file_name = $this->getTransferOrderFileName($transfer_order);

        return $pdf->download($file_name);
    }
}
