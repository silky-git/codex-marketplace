<?php

namespace Modules\Warehouse\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Models\Auth\User;
use App\Models\Document\Document as GeneralDocument;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;
use Modules\Warehouse\Enums\FulfillmentDeliveryTypes;
use Modules\Warehouse\Enums\FulfillmentItemStatus;
use Modules\Warehouse\Enums\FulfillmentPackUom;
use Modules\Warehouse\Enums\FulfillmentTimelines;
use Modules\Warehouse\Http\Requests\CreateFulfillmentRequest;
use Modules\Warehouse\Http\Requests\UpdatePackingFulfillmentRequest;
use Modules\Warehouse\Http\Requests\UpdatePickingFulfillmentRequest;
use Modules\Warehouse\Http\Requests\UpdateShippingFulfillmentRequest;
use Modules\Warehouse\Jobs\Fulfillments\CreateFulfillment;
use Modules\Warehouse\Jobs\Fulfillments\CreateFulfillmentTimeline;
use Modules\Warehouse\Jobs\Fulfillments\UpdatePackingFulfillment;
use Modules\Warehouse\Jobs\Fulfillments\UpdatePickingFulfillment;
use Modules\Warehouse\Jobs\Fulfillments\UpdateShippingFulfillment;
use Modules\Warehouse\Models\DocumentFulfillment;
use Modules\Warehouse\Services\FulfillmentOrderItemsSorter;
use Modules\SalesPurchaseOrders\Models\SalesOrder\Model as Document;
use Carbon\Carbon;
use Modules\Inventory\Models\TransferOrder;
use Modules\Warehouse\Exports\ExportFulfillments;
use Modules\Warehouse\Http\Requests\CreateDirectFulfillmentRequest;
use Modules\Warehouse\Jobs\Fulfillments\CreateDirectFulfillment;

class Fulfillment extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $search = request('search');
        $status = request('status');

        $query = DocumentFulfillment::with(['document', 'warehouse']);

        if (!empty($status) && $status != "all") {
            $query->where('status', $status);
        }

        if ($search && !empty(trim($search))) {
            $query->searchArabic($search);
        }

        $fulfillments = $query->collect();

        $users = User::enabled()->pluck('name', 'id');
        $statuses = collect(DocumentFulfillmentsStatus::cases())
            ->whereIn('value', ['pending', 'picking', 'packing', 'shipping', 'fulfilled'])
            ->pluck('name', 'value');

        return $this->response('warehouse::fulfillments.index', compact('fulfillments', 'users', 'statuses'));
    }
    /**
     * Display create direct option page.
     *
     * @return Response
     */
    public function createDirectOption(Request $request, $documentId)
    {
        if ($request['document_type'] == get_class(new TransferOrder())) {
            $document = TransferOrder::where('id', $documentId)->first();
            $documentType = get_class(new TransferOrder());
        } else {
            $document = Document::where('id', $documentId)->first();
            $documentType = get_class(new GeneralDocument());
        }

        $document->load('items');

        $uom = collect(FulfillmentPackUom::cases())->pluck('name', 'value');

        $delivery_types =  collect(FulfillmentDeliveryTypes::cases())->pluck('name', 'value');

        return $this->response('warehouse::fulfillments.create.direct-fulfillment', compact('document', 'uom', 'delivery_types', 'documentType'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function storeDirectFulfillment(CreateDirectFulfillmentRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateDirectFulfillment($request));
        if ($response['data']['success'] && !is_null($response['data']['data'])) {

            if ($response['data']['data']['document_type'] == get_class(new TransferOrder())) {
                $response['redirect'] =  route('inventory.transfer-orders.show', $response['data']['data']['document_id']);
            } else {
                $response['redirect'] = route('sales-purchase-orders.sales-orders.show', ['company_id' => company_id(), 'sales_order' => $response['data']['data']['document_id']]);
            }

            $message = trans('messages.success.added', ['type' => trans_choice('warehouse::fulfillments.name', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = back();

            $message = $response['data']['error'];
            $response['message'] = $message;

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(CreateFulfillmentRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateFulfillment($request));

        if ($response['data']['success'] && !is_null($response['data']['data'])) {
            $response['redirect'] = back();
            $message = trans('messages.success.added', ['type' => trans_choice('warehouse::fulfillments.name', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = back();

            $message = $response['data']['error'];
            $response['message'] = $message;

            flash($message)->error()->important();
        }

        return back()->with($response['message']);
    }

    /**
     * Show the fulfillment details page
     *
     * @param int $id
     * @return Response
     */
    public function show(DocumentFulfillment $fulfillment)
    {
        $fulfillment->load('document','items','items.document_items');

        $users = User::enabled()->pluck('name', 'id');

        $formatted_prepare_date = Carbon::create($fulfillment->prepare_date)->format('l jS \of F Y h:i:s A');

        $fulfillment->forShippingPage();

        return view('warehouse::fulfillments.show.index', compact('fulfillment', 'users', 'formatted_prepare_date'));
    }

    /**
     * Show the pending page (where user can be assigned to fulfillment document)
     *
     * @param int $id
     * @return Response
     */
    public function showPending(DocumentFulfillment $fulfillment)
    {
        $users = User::enabled()->pluck('name', 'id');
        return view('warehouse::fulfillments.show.pending', compact('fulfillment', 'users'));
    }

    /**
     * Update Pending Fulfillment.
     *
     * @param Request $request
     * @return Response
     */
    public function updatePending(Request $request, DocumentFulfillment $fulfillment)
    {
        $this->validate($request, [
            'assigned_user_id' => 'required|integer|exists:users,id',
            'status' => 'required|in:' . DocumentFulfillmentsStatus::READY_PICKING->value,
        ]);

        if ($fulfillment->status == DocumentFulfillmentsStatus::PENDING->value) {
            $fulfillment->update([
                'status' => DocumentFulfillmentsStatus::READY_PICKING->value,
                'assigned_user_id' => $request->assigned_user_id
            ]);
            $this->ajaxDispatch(new CreateFulfillmentTimeline($fulfillment->id, FulfillmentTimelines::ASSIGNED->value));
            $this->ajaxDispatch(new CreateFulfillmentTimeline($fulfillment->id, FulfillmentTimelines::START_PICKING->value));
        } else {
            $fulfillment->update([
                'assigned_user_id' => $request->assigned_user_id
            ]);
            $this->ajaxDispatch(new CreateFulfillmentTimeline($fulfillment->id, FulfillmentTimelines::ASSIGNED->value));
        }

        $message = trans('messages.success.updated', ['type' => trans_choice('warehouse::fulfillments.name', 1)]);

        flash($message)->success();

        return response()->json([
            'redirect' => route('warehouse.fulfillment.showPicking', ['fulfillment' => $fulfillment->id, 'company_id' => company_id()])
        ]);
    }

    /**
     * Show the picking page
     *
     * @param int $id
     * @return Response
     */
    public function showPicking(DocumentFulfillment $fulfillment)
    {
        if ($fulfillment->status == DocumentFulfillmentsStatus::PENDING->value) {
            $fulfillment->update([
                'status' => DocumentFulfillmentsStatus::PICKING->value
            ]);

            $this->ajaxDispatch(new CreateFulfillmentTimeline($fulfillment->id, FulfillmentTimelines::START_PICKING->value));
        };

        $fulfillment->load(['items', 'warehouse', 'comments' => function ($query) {
            $query->withUser();
        }]);

        return view('warehouse::fulfillments.show.picking', compact('fulfillment'));
    }
    /**
     * Show the packing page
     *
     * @param int $id
     * @return Response
     */
    public function showPacking(DocumentFulfillment $fulfillment)
    {
        $fulfillment->forPackingPage();

        $uom = collect(FulfillmentPackUom::cases())->pluck('name', 'value');

        return view('warehouse::fulfillments.show.packing', compact('fulfillment', 'uom'));
    }
    /**
     * Show the shipping page
     *
     * @param int $id
     * @return Response
     */
    public function showShipping(DocumentFulfillment $fulfillment)
    {
        $fulfillment->forShippingPage();

        $delivery_types =  collect(FulfillmentDeliveryTypes::cases())->pluck('name', 'value');

        return view('warehouse::fulfillments.show.shipping', compact('fulfillment', 'delivery_types'));
    }
    /**
     * Authorize/Update Fulfillment status, and proceed to next action
     *
     * @param DocumentFulfillment $fulfillment
     * @param DocumentFulfillmentsStatus $status
     * @return Response
     */
    public function proceedToAction(DocumentFulfillment $fulfillment, DocumentFulfillmentsStatus $status)
    {
        $route = back();
        switch ($status->value) {
            case 'pending':
                break;
            case 'picking':
                $fulfillment->update([
                    'status' => $status->value
                ]);
                $this->ajaxDispatch(new CreateFulfillmentTimeline($fulfillment->id, FulfillmentTimelines::START_PICKING->value));
                $route = route('warehouse.fulfillment.showPicking', ['fulfillment' => $fulfillment->id]);
                break;
            case 'packing':
                $fulfillment->update([
                    'status' => $status->value
                ]);
                $this->ajaxDispatch(new CreateFulfillmentTimeline($fulfillment->id, FulfillmentTimelines::START_PACKING->value));
                $route = route('warehouse.fulfillment.showPacking', ['fulfillment' => $fulfillment->id]);
                break;
            case 'shipping':
                $fulfillment->update([
                    'status' => $status->value
                ]);
                $this->ajaxDispatch(new CreateFulfillmentTimeline($fulfillment->id, FulfillmentTimelines::START_SHIPPING->value));
                $route = route('warehouse.fulfillment.showShipping', ['fulfillment' => $fulfillment->id]);
                break;
            case 'canceled':
                $fulfillment->update([
                    'status' => $status->value
                ]);
                $this->ajaxDispatch(new CreateFulfillmentTimeline($fulfillment->id, FulfillmentTimelines::CLOSED->value));
                $route = route('warehouse.fulfillment.index');
                break;
            case 'fulfilled':
                $fulfillment->update([
                    'status' => $status->value
                ]);
                $this->ajaxDispatch(new CreateFulfillmentTimeline($fulfillment->id, FulfillmentTimelines::CLOSED->value));
                $route = route('warehouse.fulfillment.index');
                break;

            default:
                $route = back();
                break;
        }

        return redirect($route);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function updatePicking(UpdatePickingFulfillmentRequest $request, DocumentFulfillment $fulfillment)
    {
        $response = $this->ajaxDispatch(new UpdatePickingFulfillment($request));

        if ($response['data']['success']) {
            $response['redirect'] = route('warehouse.fulfillment.index');
            $message = trans('messages.success.updated', ['type' => trans_choice('warehouse::fulfillments.name', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('warehouse.fulfillment.showPicking', ['fulfillment' => $fulfillment->id, 'company_id' => company_id()]);

            $message = $response['data']['error'];
            $response['message'] = $message;

            flash($message)->error()->important();
        }

        return response()->json($response);
    }
    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function updatePacking(UpdatePackingFulfillmentRequest $request, DocumentFulfillment $fulfillment)
    {
        $response = $this->ajaxDispatch(new UpdatePackingFulfillment($request, $fulfillment));

        if ($response['data']['success']) {
            $response['redirect'] = route('warehouse.fulfillment.index');
            $message = trans('messages.success.updated', ['type' => trans_choice('warehouse::fulfillments.name', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('warehouse.fulfillment.showPacking', ['fulfillment' => $fulfillment->id, 'company_id' => company_id()]);

            $message = $response['data']['error'];
            $response['message'] = $message;

            flash($message)->error()->important();
        }

        return response()->json($response);
    }
    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function updateShipping(UpdateShippingFulfillmentRequest $request, DocumentFulfillment $fulfillment)
    {
        $response = $this->ajaxDispatch(new UpdateShippingFulfillment($request, $fulfillment));

        if ($response['data']['success']) {
            $response['redirect'] = route('warehouse.fulfillment.index');
            $message = trans('messages.success.updated', ['type' => trans_choice('warehouse::fulfillments.name', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('warehouse.fulfillment.showShipping', ['fulfillment' => $fulfillment->id, 'company_id' => company_id()]);

            $message = $response['data']['error'];
            $response['message'] = $message;

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Print Picklist/Slip.
     *
     * @param int $id
     * @return Response
     */
    public function printPicklist(DocumentFulfillment $fulfillment)
    {
        $fulfillment->forPrintPicklist();

        return view('warehouse::fulfillments.print-views.picking-slip', compact('fulfillment'));
    }

    /**
     * Print Packing/Shipping Slip.
     *
     * @param int $id
     * @return Response
     */
    public function printPackingSlip(DocumentFulfillment $fulfillment)
    {
        $fulfillment->forPrintPackingSlip();

        return view('warehouse::fulfillments.print-views.packing-slip', compact('fulfillment'));
    }


    public function export()
    {
        return $this->exportExcel(new ExportFulfillments, trans_choice('warehouse::fulfillments.name', 2));
    }
}
