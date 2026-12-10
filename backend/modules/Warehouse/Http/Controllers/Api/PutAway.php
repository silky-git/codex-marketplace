<?php

namespace Modules\Warehouse\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use Illuminate\Support\Collection;
use Modules\Inventory\Models\Item;
use Modules\Warehouse\Http\Requests\Api\AssignItemToBinLocationsRequest;
use Modules\Warehouse\Http\Requests\Api\UnassignItemFromBinLocationsRequest;
use Modules\Warehouse\Jobs\Api\AssignItemToBinLocation;
use Modules\Warehouse\Models\BinLocationInventoryItems;
use Modules\Warehouse\Traits\MobileApiResponse;

class PutAway extends ApiController
{
    use MobileApiResponse;


    # Scan Item Barcode
    public function scanItem($item_barcode)
    {
        $item = Item::where('barcode', (string) $item_barcode)
            ->with([
                'binLocations',
                'item' => function ($query) {
                    $query->with([
                        'category'
                    ]);
                }
            ])
            ->first();

        if ($item && !is_null($item)) {
            ## Response
            return $this->JsonResponse(
                $state = true,
                $message = $this->translationsViaReqKey('warehouse::api.data_fetched'),
                $code = 200,
                $data = [
                    'item' => $this->transfromScannedItemData($item)
                ]
            );
        }

        ## Failed Response
        return $this->JsonResponse(
            $state = false,
            $message = $this->translationsViaReqKey('warehouse::api.not_found'),
            $code = 404,
            $data = null,
            $error = $this->translationsViaReqKey('warehouse::api.not_found')
        );
    }

    # Assign Item to Bin Location
    public function assignItemToBinLocation(AssignItemToBinLocationsRequest $request)
    {
        $item = Item::where('barcode', (string) $request->item_barcode)
            ->with([
                'item' => function ($query) {
                    $query->with([
                        'category'
                    ]);
                }
            ]);

        ## Not Found
        if (!$item->first() || is_null($item->first())) {
            return $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.not_found'),
                $code = 404,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::api.not_found')
            );
        }

        ## Dispatch Job
        $response = $this->ajaxDispatch(new AssignItemToBinLocation($request));

        ## Success
        if ($response['success']) {
            $item = $item->first()->load('binLocations');

            return $this->JsonResponse(
                $state = true,
                $message = $this->translationsViaReqKey('warehouse::binLocations.api_messages.item_assigned_to_bin'),
                $code = 200,
                $data = [
                    'item' => $this->transfromItemData(collect($item))
                ]
            );
        }

        ## Failed Response
        return $this->JsonResponse(
            $state = false,
            $message = $response['message'] ?? $this->translationsViaReqKey('warehouse::api.error_upd_data'),
            $code = 500,
            $data = null,
            $error = $response['message'] ?? $this->translationsViaReqKey('warehouse::api.error_upd_data')
        );
    }

    # Unassign Item from Bin Location
    public function unassignBinFromItem(UnassignItemFromBinLocationsRequest $request)
    {
        $bin =  BinLocationInventoryItems::where([
            'inventory_item_id' => $request->item_id,
            'bin_location_id' =>  $request->location_id
        ]);

        $item = Item::where('id', $request->item_id)
            ->with([
                'item' => function ($query) {
                    $query->with([
                        'category'
                    ]);
                }
            ]);

        if ($bin->exists()) {

            $bin->forceDelete();

            $item = $item->first()->load('binLocations');

            ## Success
            return $this->JsonResponse(
                $state = true,
                $message = $this->translationsViaReqKey('warehouse::binLocations.api_messages.item_unassigned_to_bin'),
                $code = 200,
                $data = [
                    'item' => $this->transfromItemData(collect($item))
                ]
            );
        }

        ## Failed Response
        return $this->JsonResponse(
            $state = false,
            $message = $this->translationsViaReqKey('warehouse::api.error_perf_operation'),
            $code = 500,
            $data = null,
            $error = $this->translationsViaReqKey('warehouse::api.error_perf_operation')
        );
    }

    ## Tranform Scanned Item Data
    private function transfromScannedItemData(Item $item): Collection
    {
        $result = [
            "id" => $item->id,
            "company_id" => $item->company_id,
            "item_id" => $item->item_id,
            "opening_stock" => $item->opening_stock,
            "opening_stock_value" => $item->opening_stock_value,
            "reorder_level" => $item->reorder_level,
            "barcode" => $item->barcode,
            "vendor_id" => $item->vendor_id,
            "created_from" => $item->created_from,
            "created_by" => $item->created_by,
            "created_at" => $item->created_at,
            "updated_at" => $item->updated_at,
            "deleted_at" => $item->deleted_at,
            "sku" => $item->sku,
            "warehouse_id" => $item->warehouse_id,
            "default_warehouse" => $item->default_warehouse,
            "unit" => $item->units,
            "returnable" => $item->returnable,
            "binlocation_ids" => $item->binlocation_ids,
            "item_name" => $item->item_name,
            "item_quantity" => $item->item_name,
            "bin_locations" => $item->binLocations,
            "item_description" => $item->item->description ?? null,
            "item_img" => $item->item->img ?? null,
            "item_category" => $item->item->category ?? null,
            "item_media" => $item->item->media ?? null,
        ];

        return collect($result);
    }

    ## Tranform Item Data
    private function transfromItemData(Collection $item): Collection
    {
        $result = [
            "id" => $item['id'],
            "company_id" => $item['company_id'],
            "item_id" => $item['item_id'],
            "opening_stock" => $item['opening_stock'],
            "opening_stock_value" => $item['opening_stock_value'],
            "reorder_level" => $item['reorder_level'],
            "barcode" => $item['barcode'],
            "vendor_id" => $item['vendor_id'],
            "created_from" => $item['created_from'],
            "created_by" => $item['created_by'],
            "created_at" => $item['created_at'],
            "updated_at" => $item['updated_at'],
            "deleted_at" => $item['deleted_at'],
            "sku" => $item['sku'],
            "warehouse_id" => $item['warehouse_id'],
            "default_warehouse" => $item['default_warehouse'],
            "unit" => $item['unit'],
            "returnable" => $item['returnable'],
            "binlocation_ids" => $item['binlocation_ids'],
            "item_name" => $item['item_name'],
            "item_quantity" => $item['item_name'],
            "bin_locations" => $item['bin_locations'],
            "item_description" => $item['item']['description'] ?? null,
            "item_img" => $item['item']['img'] ?? null,
            "item_category" => $item['item']['category'] ?? null,
            "item_media" => $item['item']['media'] ?? null,
        ];

        return collect($result);
    }
}
