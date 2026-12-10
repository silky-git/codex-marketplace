<?php


namespace Modules\Pos\Services;

use App\Models\Common\Item;
use App\Models\Setting\Tax;
use Illuminate\Support\Facades\Log;
use Modules\Inventory\Models\Bundle;
use Modules\Inventory\Models\Warehouse;
use Modules\Inventory\Models\Item as InventoryItem;

class OrdersService
{

    public function formatOrdersExcelSheetData($ordersData)
    {

        $groupedData = [];
        foreach ($ordersData['orders'] as $item) {
            $orderRef = $item['order_ref'];
            $order = collect($ordersData['orders'])->firstWhere('order_ref', $orderRef);
            $items = collect($ordersData['items'])->where('order_ref', $orderRef)->values()->map(function ($item) use ($ordersData, $orderRef) {
                if ($item['item_type'] == "bundle") {
                    $item['item_id'] = optional(Bundle::where('name', $item['name'])->first())->id;
                    if (!isset($item['item_id'])) { // if the there is no bundle exist with this name trait it as normal item in the order
                        $item['item_type'] = "item";
                    }
                } else {
                    $item['item_id'] = optional(Item::name($item['name'])->first())->id;
                }
                $warehouseId = optional(Warehouse::name($item['warehouse_name'])->first())->id;
                if (!isset($warehouseId)) {
                    $warehouseId = optional(InventoryItem::where('item_id', $item['item_id'])->where('default_warehouse', 1)->first())->warehouse_id;
                }


                $item['warehouse_id'] = $warehouseId;

                $item["tax_ids"] =  collect($ordersData['item_taxes'])->where('order_ref', $orderRef)->values()->map(function ($taxes) {
                    $tax = optional(Tax::name($taxes['tax_name'])->first())->id;

                    if (empty($tax)) {
                        $tax = Tax::create(
                            [
                                'name' => $taxes['tax_name'],
                                'rate' => $taxes['tax_rate'],
                                'type' => "normal",
                                'enabled' => 1,
                                'created_from' => 'core:import',
                                'company_id' => company_id()
                            ]
                        )->id;
                    }

                    return $tax;
                })->toArray();


                return $item;
            })->toArray();






            $payments = collect($ordersData['payments'])->where('order_ref', $orderRef)->values()->toArray();

            $groupedData[] = [
                'order' => $order,
                'items' => $items,
                'payments' => $payments,
            ];
        }



        return $groupedData;
    }
}
