<?php

namespace Modules\Inventory\BulkActions;

use App\Abstracts\BulkAction;
use Modules\Inventory\Models\ItemGroup;
use Modules\Inventory\Jobs\ItemGroups\DeleteItemGroup;

class ItemGroups extends BulkAction
{
    public $model = ItemGroup::class;

    public $text = 'inventory::general.itemGroups';

    public $path = [
        'group' => 'inventory',
        'type' => 'itemGroups',
    ];

    public $actions = [
        'enable' => [
            'name' => 'general.enable',
            'message' => 'bulk_actions.message.enable',
            'path' =>  ['group' => 'inventory', 'type' => 'itemGroups'],
            'type' => '*',
            'permission' => 'update-inventory-item-groups',
        ],
        'disable' => [
            'name' => 'general.disable',
            'message' => 'bulk_actions.message.disable',
            'path' =>  ['group' => 'inventory', 'type' => 'itemGroups'],
            'type' => '*',
            'permission' => 'update-inventory-item-groups',
        ],
        'delete' => [
            'name' => 'general.delete',
            'message' => 'bulk_actions.message.delete',
            'path' =>  ['group' => 'inventory', 'type' => 'itemGroups'],
            'type' => '*',
            'permission' => 'delete-inventory-item-groups',
        ],
    ];

    public function destroy($request)
    {
        $items = $this->getSelectedRecords($request);

        foreach ($items as $item) {
            try {
                $this->dispatch(new DeleteItemGroup($item));
            } catch (\Exception $e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }
}
