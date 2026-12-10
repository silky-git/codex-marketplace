<?php

namespace Modules\Inventory\BulkActions;

use App\Abstracts\BulkAction;
use App\Models\Common\Item;
use App\Jobs\Common\DeleteItem;
use Modules\Inventory\Jobs\Items\DeleteItem as InventoryDeleteItem;

class Items extends BulkAction
{
    public $model = Item::class;

    public $text = 'general.items';

    public $path = [
        'group' => 'inventory',
        'type' => 'items',
    ];

    public $actions = [
        'enable' => [
            'name' => 'general.enable',
            'message' => 'bulk_actions.message.enable',
            'path' =>  ['group' => 'inventory', 'type' => 'items'],
            'type' => '*',
            'permission' => 'update-common-items',
        ],
        'disable' => [
            'name' => 'general.disable',
            'message' => 'bulk_actions.message.disable',
            'path' =>  ['group' => 'inventory', 'type' => 'items'],
            'type' => '*',
            'permission' => 'update-common-items',
        ],
        'delete' => [
            'name' => 'general.delete',
            'message' => 'bulk_actions.message.delete',
            'path' =>  ['group' => 'inventory', 'type' => 'items'],
            'type' => '*',
            'permission' => 'delete-common-items',
        ],

        'bulkPrints' => [
            'name' => 'general.print_barcode',
            'message' => 'bulk_actions.message.bulk_print',
            'path' =>  ['group' => 'inventory', 'type' => 'items'],
            'type' => '*',
            'permission' => 'read-common-items',
            'icon' => 'file_download',
        ],

        'incomeAccount' => [
            'name' => 'general.update_income_account',
            'message' => "bulk_actions.message.income_account",
            'path' =>  ['group' => 'inventory', 'type' => 'items'],
            'type' => '*',
            'permission' => 'update-common-items',
            'icon' => 'published_with_changes',
        ],
    ];

    public function destroy($request)
    {
        $items = $this->getSelectedRecords($request);

        foreach ($items as $item) {
            try {
                $inventory_item = $item->inventory()->first();

                if (empty($inventory_item)) {
                    $this->dispatch(new DeleteItem($item));
                } else {
                    $this->dispatch(new InventoryDeleteItem($item));
                }
            } catch (\Exception $e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }

    /**
     * Bulk print barcodes.
     *
     * @param $request
     *
     * @return Response
     */
    public function bulkPrints($request)
    {
        $items = $this->getSelectedRecords($request);

        return redirect()->route('inventory.items.bulk-prints', ['items' => $items->pluck('id')->toArray() ]);
    }

    public function incomeAccount($request)
    {
        $items = $this->getSelectedRecords($request);

        return redirect()->route('inventory.items.bulk-income-account', ['items' => $items->pluck('id')->toArray() ]);

    }

    public function disable($request)
    {
        $items = $this->getSelectedRecords($request, 'document_items');
        foreach ($items as $item) {
            // TODO: Add check for document status (draft, open, etc) anything other than final status of invoices/purchases like paid, received, invoiced, etc
            if(isset($item->document_items) && $item->document_items->isNotEmpty()){
                flash(trans('messages.warning.disabled', ['name' => $item->name, 'text' => trans_choice('general.documents', 1)]))->error()->important();
                continue;
            }

            $item->enabled = false;
            $item->save();
        }
    }
}
