<?php

namespace Database\Seeds;

use App\Abstracts\Model;
use App\Models\Document\DocumentItem;
use Modules\Inventory\Models\Item;
use App\Models\ViewDocumentStockData;
use App\Traits\Jobs;
use Illuminate\Database\Seeder;
use Modules\Inventory\Jobs\Histories\CreateHistory;

class ViewDocumentStock extends Seeder
{
    use Jobs;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->create();

        Model::reguard();
    }

    private function create()
    {
        // get company id
        $company_id = $this->command->argument('company');

        $viewItems = ViewDocumentStockData::select("*")->get()->toArray();

        // get all data in view table
        foreach($viewItems as $viewItem){

            $item = Item::where('company_id', $company_id)
                        ->where('item_id', $viewItem['item_id'])
                        ->where('warehouse_id', $viewItem['warehouse_id'])
                        ->first();

            if(isset($item)){
                // update opening stock for valid inventory stock should be
                $item->update([
                    'opening_stock' => $viewItem['inventory_stock_should_be']
                ]);
            }

            // get all document items for this item to check if it have inventory history or not
            $document_items = DocumentItem::where('company_id', $company_id)
                                ->where('item_id', $viewItem['item_id'])
                                ->get();

            foreach($document_items as $document_item){

                $inventory_history = $document_item->inventory_history()
                                    ->where('company_id', $company_id)
                                    ->where('warehouse_id', $viewItem['warehouse_id'])
                                    ->first();

                // check if isset inventory history update quantity by document item quantity
                if(!is_null($inventory_history) || !empty($inventory_history)){

                    $inventory_history->update([
                        'quantity' => $document_item->quantity
                    ]);

                }else {

                    $history_data =[
                        'company_id' => $company_id,
                        'user_id' => $document_item->created_by,
                        'item_id' => $document_item->item_id,
                        'type_id' => $document_item->id,
                        'type_type' => get_class($document_item),
                        'warehouse_id' => $viewItem['warehouse_id'],
                        'quantity' => $document_item->quantity,
                    ];

                    $this->dispatch(new CreateHistory($history_data));
                }
            }

            //remove from the history the not necessary relation like PO, SO
            $purchase_sales_document_items = DocumentItem::where('company_id', $company_id)->whereIn('type', ['purchase-order', 'sales-order'])->where('item_id', $viewItem['item_id'])->get();

            foreach($purchase_sales_document_items as $purchase_sales_item){

                $purchase_sales_history = $purchase_sales_item->inventory_history()->where('company_id', $company_id)->where('warehouse_id', $viewItem['warehouse_id'])->first();

                $purchase_sales_history->delete();
            }
        }
    }
}
