<?php

namespace Modules\Warehouse\Http\Controllers\Api;

use Dom\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Abstracts\Http\ApiController;
use Modules\Warehouse\Traits\MobileApiResponse;
use App\Models\Document\Document as MainDocument;
use Modules\Warehouse\Enums\FulfillmentTimelines;
use Modules\Warehouse\Models\DocumentFulfillment;
use Modules\Warehouse\Models\FulfillmentPackUnit;
use Illuminate\Http\Exceptions\HttpResponseException;
use Modules\Warehouse\Models\DocumentFulfillmentItem;
use Modules\Warehouse\Enums\DocumentFulfillmentsStatus;
use Modules\Warehouse\Jobs\Api\Fulfillments\BatchUpdateStatus;
use Modules\Warehouse\Jobs\Api\Fulfillments\IncreaseItemQuantity;
use Modules\Warehouse\Jobs\Fulfillments\CreateFulfillmentTimeline;
use Modules\Warehouse\Jobs\Fulfillments\UpdateShippingFulfillment;
use Modules\Warehouse\Http\Requests\Api\IncreaseItemQuantityRequest;
use Modules\Warehouse\Http\Requests\Api\CreateFulfillmentPackRequest;
use Modules\Warehouse\Jobs\Api\Fulfillments\FinishPackingFulfillment;
use Modules\Warehouse\Jobs\Api\Fulfillments\SubmitPackingFulfillment;
use Modules\Warehouse\Jobs\Api\Fulfillments\UpdatePickingFulfillment;
use Modules\Warehouse\Http\Requests\Api\StartPickingFulfillmentRequest;
use Modules\Warehouse\Http\Requests\Api\StartShippingFulfillmentRequest;
use Modules\Warehouse\Http\Requests\Api\BatchUpdateFulfillmentStatusRequest;
use App\Models\Document\DocumentItem;
use App\Models\Common\Item;

class Fulfillment extends ApiController
{
    use MobileApiResponse;

    # Get All Fulfillments
    public function index()
    {
        $fulfillments = DocumentFulfillment::loadApiTable()->collect();



        $fulfillments = $fulfillments->map(function ($fulfillment) {

            //Document wihoutglobal scope where id = $fulfillment->document_id
            $document = MainDocument::withoutGlobalScopes()
                ->where('id', $fulfillment->document_id)
                ->first();

            $base_output = [
                "id" =>  $fulfillment->id,
                "name" => $fulfillment->name,
                "status" => $fulfillment->status,
                "created_at" => $fulfillment->created_at,
                "permissions" =>  $fulfillment->permissions,
                "document" => [
                    "id" => $document->id,
                    "document_number" => $document->document_number,
                    "type" => $document->type,
                ],
                "warehouse" => $fulfillment->warehouse
            ];

            if (request()->has('status') && request()->status == 'pending') {
                $base_output['assigned'] = (!is_null($fulfillment->assigned_user_id)) ? true : false;
            }

            return $base_output;
        });

        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey('warehouse::api.data_fetched'),
            $code = 200,
            $data = ['fulfillments' => $fulfillments]
        );
    }

    # Get Details for a Fulfillment
    public function show($id)
    {
        $fulfillment = DocumentFulfillment::where(['id' => $id, 'company_id' => company_id()]);

        if ($fulfillment->exists()) {

            $fulfillment = $fulfillment->first()->forShowPage();

            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.data_fetched'),
                $code = 200,
                $data = ['fulfillment' => $fulfillment],
            );
        }

        return $this->JsonResponse(
            $state = false,
            $message = $this->translationsViaReqKey('warehouse::api.not_found'),
            $code = 404,
            $data = null,
            $error = $this->translationsViaReqKey('warehouse::api.not_found')
        );
    }


    # Assign Fulfillment To Current User
    public function assignFulfillmentToUser($fulfillment_id)
    {
        $fulfillment = DocumentFulfillment::query()->where(['id' => $fulfillment_id, 'company_id' => company_id()]);

        ## Check if Fulfillment exists
        if ($fulfillment->doesntExist()) {
            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.not_found'),
                $code = 404,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::api.not_found')
            );
        }

        ## Check if Assigned and Status is pending
        if ($fulfillment->where(['assigned_user_id' => null, 'status' => DocumentFulfillmentsStatus::PENDING->value])->doesntExist()) {
            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::fulfillments.api_messages.fulfillment_assigned'),
                $code = 400,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::fulfillments.api_messages.fulfillment_assigned')
            );
        }

        ## Update Status
        $fulfillment->update([
            'status' => DocumentFulfillmentsStatus::READY_PICKING->value,
            'assigned_user_id' => user_id()
        ]);

        ## Create Timelines
        $this->ajaxDispatch(new CreateFulfillmentTimeline($fulfillment_id, FulfillmentTimelines::ASSIGNED->value));
        $this->ajaxDispatch(new CreateFulfillmentTimeline($fulfillment_id, FulfillmentTimelines::START_PICKING->value));

        ## Response
        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey('warehouse::fulfillments.api_messages.fulfillment_assigned_to_user'),
            $code = 201,
            $data = null,
        );
    }

    # Get Fulfillment Picklist Details
    public function getFulfillmentPicklist($fulfillment_id)
    {
        $fulfillment = DocumentFulfillment::query()->where(['id' => $fulfillment_id, 'company_id' => company_id()]);

        ## Check if Fulfillment exists
        if ($fulfillment->doesntExist()) {
            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.not_found'),
                $code = 404,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::api.not_found')
            );
        }

        $fulfillment = $fulfillment->first()->load(['items', 'warehouse', 'comments' => function ($query) {
            $query->withUser();
        }]);

        $fulfillment = collect($fulfillment)->put('items', $this->filterFulfillmentPicklistItems($fulfillment->items));

        ## Response
        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey('warehouse::api.data_fetched'),
            $code = 200,
            $data = ['fulfillment' => $fulfillment],
        );
    }

    # Increase Fulfillment Item Quantity
    public function incrementItemQuantity(IncreaseItemQuantityRequest $request)
    {
        ## Dispatch Update Job
        $response = $this->ajaxDispatch(new IncreaseItemQuantity($request));

        if ($response['success']) {

            $message = $response['data']['message'];

            $state = ($response['data']['code'] && $response['data']['code'] === 409) ? false : true;

            $error = $state ? null : $message;

            return $this->JsonResponse(
                $state = $state,
                $message = $message,
                $code = $response['data']['code'],
                $data = null,
                $error = $error
            );
        }

        $error_inc_item_qty = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.error_inc_item_qty');

        ## Update Failed Response
        return $this->JsonResponse(
            $state = false,
            $message = $response['data']['error'] ?? $error_inc_item_qty,
            $code = 500,
            $data = null,
            $error = $response['data']['error'] ?? $error_inc_item_qty,
        );
    }

    # Get Fulfillments For Picking and Waiting with additional details
    public function pickingAndWaiting()
    {
        $fulfillments = DocumentFulfillment::loadApiPickingAndWaiting()->collect();

        $fulfillments = $fulfillments->map(function ($fulfillment) {

            //Document wihoutglobal scope where id = $fulfillment->document_id
            $document = MainDocument::withoutGlobalScopes()
                ->where('id', $fulfillment->document_id)
                ->first();

            $item_count = $fulfillment->items->count() ?? 0;

            return [
                "id" =>  $fulfillment->id,
                "name" => $fulfillment->name,
                "status" => $fulfillment->status,
                "created_at" => $fulfillment->created_at,
                "permissions" =>  $fulfillment->permissions,
                "document" => [
                    "id" => $document->id,
                    "document_number" => $document->document_number,
                    "type" => $document->type,
                ],
                "warehouse" => $fulfillment->warehouse,
                "total_items_quantity"  => $fulfillment->quantity,
                "total_items_picked_quantity" => $fulfillment->pickedQuantity,
                "total_items" => $item_count,
                "assigned" => (!is_null($fulfillment->assigned_user_id)) ? true : false,
            ];
        })->groupBy('status')->all();


        $fulfillment_output = [
            'started' => [],
            'waiting' => []
        ];

        if (array_key_exists(DocumentFulfillmentsStatus::PENDING->value, $fulfillments)) {
            $fulfillment_output['waiting'] =
                array_merge(
                    $fulfillment_output['waiting'],
                    $fulfillments[DocumentFulfillmentsStatus::PENDING->value]->all()
                );
        };

        if (array_key_exists(DocumentFulfillmentsStatus::PICKING->value, $fulfillments)) {
            $fulfillment_output['started'] =
                array_merge(
                    $fulfillment_output['started'],
                    $fulfillments[DocumentFulfillmentsStatus::PICKING->value]->all()
                );
        };

        if (array_key_exists(DocumentFulfillmentsStatus::READY_PICKING->value, $fulfillments)) {
            $fulfillment_output['started'] =
                array_merge(
                    $fulfillment_output['started'],
                    $fulfillments[DocumentFulfillmentsStatus::READY_PICKING->value]->all()
                );
        };

        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey('warehouse::api.data_fetched'),
            $code = 200,
            $data = ['fulfillments' => $fulfillment_output]
        );
    }

    # Start Picking Fulfillment Items
    public function startPickingFulfillment(StartPickingFulfillmentRequest $request, $fulfillment_id)
    {
        ## 404 Error if not found
        if (!$this->fulfillmentExists($fulfillment_id)) {
            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.not_found'),
                $code = 404,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::api.not_found'),
            );
        }

        ## Validate Item to ensure it exists in fulfillment
        if (DocumentFulfillmentItem::where('document_fulfillment_id', $fulfillment_id)->where('id', (int) $request->id)->doesntExist()) {
            $message = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.item_does_not_exist');
            throw new HttpResponseException(
                response()->json(
                    $this->buildJsonResponse(
                        $state = false,
                        $message = $message,
                        $code = 422,
                        $data = null,
                        $error = $message,
                    ),
                    422
                )
            );
        };

        ## Dispatch Update Job
        $response = $this->ajaxDispatch(new UpdatePickingFulfillment($request, $fulfillment_id));

        if ($response['success']) {

            $message = $this->translationsViaReqKey('messages.success.updated', ['type' => trans_choice('warehouse::fulfillments.name', 1)]);

            return $this->JsonResponse(
                $state = true,
                $message = $message,
                $code = 200,
                $data = null
            );
        }

        $error_upd_ful = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.error_upd_ful');

        ## Update Failed Response
        return $this->JsonResponse(
            $state = false,
            $message = $response['data']['error'] ?? $error_upd_ful,
            $code = 500,
            $data = null,
            $error = $response['data']['error'] ?? $error_upd_ful,
        );
    }

    # Handle if fulfillment exists
    private function fulfillmentExists(int $fulfillment_id): Bool
    {
        return DocumentFulfillment::where(['company_id' => company_id(), 'id' => $fulfillment_id])->exists() ? true : false;
    }

    # Start Packing Fulfillment Items
    public function startPackingFulfillment($fulfillment_id)
    {
        ## 404 Error if not found
        if (!$this->fulfillmentExists($fulfillment_id)) {
            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.not_found'),
                $code = 404,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::api.not_found'),
            );
        }

        ## Update Fulfillment
        DocumentFulfillment::where('id', (int) $fulfillment_id)->update([
            'status' => DocumentFulfillmentsStatus::PACKING->value
        ]);

        ## Create Timeline
        $this->ajaxDispatch(new CreateFulfillmentTimeline($fulfillment_id, FulfillmentTimelines::START_PACKING->value));

        $message = trans('messages.success.updated', ['type' => trans_choice('warehouse::fulfillments.name', 1)]);

        return $this->JsonResponse(
            $state = true,
            $message = $message,
            $code = 201,
            $data = null
        );
    }

    # Submit Packing Fulfillment Items
    public function submitPackingFulfillment(CreateFulfillmentPackRequest $request, $fulfillment_id)
    {
        ## 404 Error if not found
        if (!$this->fulfillmentExists($fulfillment_id)) {
            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.not_found'),
                $code = 404,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::api.not_found'),
            );
        }

        $this->validateSubmitPackingItems($request->items, $fulfillment_id);

        ## Dispatch Update Job
        $response = $this->ajaxDispatch(new SubmitPackingFulfillment($request, DocumentFulfillment::where('id', $fulfillment_id)->first()));

        if ($response['data']['success']) {

            $message = trans('messages.success.updated', ['type' => trans_choice('warehouse::fulfillments.name', 1)]);

            return $this->JsonResponse(
                $state = true,
                $message = $message,
                $code = 201,
                $data = null
            );
        }

        $error_upd_ful = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.error_upd_ful');

        ## Update Failed Response
        return $this->JsonResponse(
            $state = false,
            $message = $response['data']['error'] ?? $error_upd_ful,
            $code = 500,
            $data = null,
            $error = $response['data']['error'] ?? $error_upd_ful,
        );
    }

    # Change Fulfillment Status to ready to ship
    public function finishPackingFulfillment($fulfillment_id)
    {
        ## 404 Error if not found
        if (!$this->fulfillmentExists($fulfillment_id)) {
            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.not_found'),
                $code = 404,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::api.not_found'),
            );
        }

        ## Dispatch Update Job
        $response = $this->ajaxDispatch(new FinishPackingFulfillment(DocumentFulfillment::where('id', $fulfillment_id)->first()));

        if ($response['data'] && $response['data'] == true) {

            $message = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.ful_ready_to_ship');

            return $this->JsonResponse(
                $state = true,
                $message = $message,
                $code = 201,
                $data = null
            );
        }

        ## Update Failed Response
        return $this->JsonResponse(
            $state = false,
            $message = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.ful_not_ready_to_ship'),
            $code = 500,
            $data = null,
            $error = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.ful_not_ready_to_ship'),
        );
    }


    # Get Packing Fulfillment Items with the allowable quantity
    public function packFulfillmentItems($fulfillment_id)
    {
        try {
            // 404 Error if not found/
            if (!$this->fulfillmentExists($fulfillment_id)) {
                return $this->JsonResponse(
                    false,
                    $this->translationsViaReqKey('warehouse::api.not_found'),
                    404,
                    null,
                    $this->translationsViaReqKey('warehouse::api.not_found'),
                );
            }



            $items = DB::table('document_fulfillment_items as dfi')
                ->leftJoin('document_items as di', 'di.id', '=', 'dfi.document_item_id')
                ->leftJoin(DB::raw('(
        SELECT document_fulfillment_item_id, SUM(quantity) AS packed_qty
        FROM fulfillment_pack_unit_items
        WHERE deleted_at IS NULL
        GROUP BY document_fulfillment_item_id
    ) as pui'), 'pui.document_fulfillment_item_id', '=', 'dfi.id')
                ->where('dfi.document_fulfillment_id', $fulfillment_id)
                ->whereNull('dfi.deleted_at')
                ->select([
                    'dfi.id',
                    'dfi.document_fulfillment_id',
                    'dfi.document_item_id',
                    'dfi.quantity',
                    'dfi.picked_quantity',
                    'dfi.status',
                    'dfi.issue_note',
                    'dfi.location_name',
                    'di.name as name',
                    DB::raw('(dfi.picked_quantity - COALESCE(pui.packed_qty, 0)) as quantity_that_can_be_packed'),
                ])
                ->get();


            return $this->JsonResponse(
                true,
                $this->translationsViaReqKey('warehouse::api.data_fetched'),
                200,
                ['items' => $items]
            );
        } catch (\Exception $e) {
            \Log::error('Error in packFulfillmentItems: ' . $e->getMessage(), [
                'fulfillment_id' => $fulfillment_id,
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->JsonResponse(
                false,
                $this->translationsViaReqKey('warehouse::api.error_occurred'),
                500,
                null,
                $e->getMessage()
            );
        }
    }


    /**
     * Validate Submit Packing Items
     * @param Array $items
     * @param Int $fulfilment_id
     * @throws HttpResponseException
     */
    private function validateSubmitPackingItems(array $items, int $fulfillment_id): void
    {
        foreach ($items as $key => $item) {
            $query = DocumentFulfillmentItem::where('document_fulfillment_id', $fulfillment_id)->where('id', (int) $item['id']);

            $item_id = $item['id'];

            if ($query->doesntExist()) {
                $message = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.pack_item_doesnt_exist', ['key' => $key, 'item_id' => $item_id]);
                throw new HttpResponseException(
                    response()->json(
                        $this->buildJsonResponse(
                            $state = false,
                            $message = $message,
                            $code = 422,
                            $data = null,
                            $error = $message,
                        ),
                        422
                    )
                );
            } else {
                $fulfillment_item = $query->first();

                if ($fulfillment_item->quantity_that_can_be_packed === 0) {
                    $message = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.pack_item_cannot_be_packed', ['key' => $key, 'item_id' => $item_id]);

                    throw new HttpResponseException(
                        response()->json(
                            $this->buildJsonResponse(
                                $state = false,
                                $message = $message,
                                $code = 422,
                                $data = null,
                                $error = $message,
                            ),
                            422
                        )
                    );
                }

                if ($item['packed_quantity'] > $fulfillment_item->quantity_that_can_be_packed) {
                    $message = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.pack_item_qty_greater', ['key' => $key, 'item_id' => $item_id]);

                    throw new HttpResponseException(
                        response()->json(
                            $this->buildJsonResponse(
                                $state = false,
                                $message = $message,
                                $code = 422,
                                $data = null,
                                $error = $message,
                            ),
                            422
                        )
                    );
                }
            }
        }
    }

    # Submit Shipping Fulfillment Items
    public function startShippingFulfillment(StartShippingFulfillmentRequest $request, $fulfillment_id)
    {
        ## 404 Error if not found
        if (!$this->fulfillmentExists($fulfillment_id)) {
            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.not_found'),
                $code = 404,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::api.not_found'),
            );
        }


        ## Dispatch Update Job
        $response = $this->ajaxDispatch(new UpdateShippingFulfillment($request, DocumentFulfillment::where('id', $fulfillment_id)->first()));

        if ($response['data']['success']) {

            $message = trans('messages.success.updated', ['type' => trans_choice('warehouse::fulfillments.name', 1)]);

            return $this->JsonResponse(
                $state = true,
                $message = $message,
                $code = 201,
                $data = null
            );
        }

        $error_upd_ful = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.error_upd_ful');

        ## Update Failed Response
        return $this->JsonResponse(
            $state = false,
            $message = $response['data']['error'] ?? $error_upd_ful,
            $code = 500,
            $data = null,
            $error = $response['data']['error'] ?? $error_upd_ful,
        );
    }

    # Change Fulfillment Status to picking
    public function statusToPicking($fulfillment_id)
    {
        $fulfillment = DocumentFulfillment::query()->where(['id' => $fulfillment_id, 'company_id' => company_id()]);

        ## Check if Fulfillment exists
        if ($fulfillment->doesntExist()) {
            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.not_found'),
                $code = 404,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::api.not_found')
            );
        }

        ## Update Status
        $fulfillment->update([
            'status' => DocumentFulfillmentsStatus::PICKING->value
        ]);

        ## Response
        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.ful_updated'),
            $code = 200,
            $data = [
                'fulfillment' => $fulfillment->first()->load('items')
            ]
        );
    }

    # Update Multiple Fulfillments Status at once
    public function batchStatusUpdate(BatchUpdateFulfillmentStatusRequest $request)
    {
        ## Dispatch Update Job
        $response = $this->ajaxDispatch(new BatchUpdateStatus($request));

        if ($response['data']['success']) {

            $message = trans('messages.success.updated', ['type' => trans_choice('warehouse::fulfillments.name', 2)]);

            return $this->JsonResponse(
                $state = true,
                $message = $message,
                $code = 200,
                $data = [
                    'fulfillments' => $response['data']['data'] ?? []
                ]
            );
        }

        $error_upd_ful = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.error_upd_ful');

        ## Update Failed Response
        return $this->JsonResponse(
            $state = false,
            $message = $response['data']['error'] ?? $error_upd_ful,
            $code = 500,
            $data = null,
            $error = $response['data']['error'] ?? $error_upd_ful,
        );
    }

    ## Filter fulfillment picklist items
    private function filterFulfillmentPicklistItems(Collection $items): array
    {
        if (request()->has('item_code') && !empty(request()->item_code)) {
            $items = $items->where('barcode', request()->item_code);
        }

        return array_values($items->all());
    }

    ## Get Pack List
    public function getPackList($fulfillment_id)
    {
        ## 404 Error if not found
        if (!$this->fulfillmentExists($fulfillment_id)) {
            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.not_found'),
                $code = 404,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::api.not_found'),
            );
        }

        $list = FulfillmentPackUnit::where('document_fulfillment_id', $fulfillment_id)
            ->select(
                "id",
                "document_fulfillment_id",
                "uom",
                "height",
                "width",
                "length",
                "weight",
                "is_fragile",
                "is_packed",
                "name"
            )->with('items', function ($query) {
                $query->select(
                    "id",
                    "document_fulfillment_id",
                    "fulfillment_pack_unit_id",
                    "quantity",
                    "document_fulfillment_item_id"
                );
            })->get();

        $all_quantities_that_can_be_packed = collect(
            DocumentFulfillment::where('id', $fulfillment_id)
                ->first()
                ->load('items')
                ->items
        )->sum('quantity_that_can_be_packed');

        $can_create_new_pack = ($all_quantities_that_can_be_packed > 0) ? true : false;

        ## Sucess Response
        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey('warehouse::fulfilments.api_messages.ful_pack_list_fetched'),
            $code = 200,
            $data = [
                'pack-list' => $list,
                'allow-new-pack' => $can_create_new_pack
            ]
        );
    }
}
