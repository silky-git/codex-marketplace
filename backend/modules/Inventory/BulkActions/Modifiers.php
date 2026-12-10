<?php

namespace Modules\Inventory\BulkActions;

use App\Abstracts\BulkAction;
use Modules\Inventory\Jobs\Modifiers\DeleteModifiers;
use Modules\Inventory\Models\Modifier;


class Modifiers extends BulkAction
{
    public $model = Modifier::class;

    public $text = 'inventory::general.modifiers';

    public $path = [
        'group' => 'inventory',
        'type' => 'modifiers',
    ];

    public $actions = [

        'enable' => [
            'name' => 'general.enable',
            'message' => 'bulk_actions.message.enable',
            'path' =>  ['group' => 'inventory', 'type' => 'modifiers'],
            'type' => '*',
            'permission' => 'update-inventory-modifiers',
        ],
        'disable' => [
            'name' => 'general.disable',
            'message' => 'bulk_actions.message.disable',
            'path' =>  ['group' => 'inventory', 'type' => 'modifiers'],
            'type' => '*',
            'permission' => 'update-inventory-modifiers',
        ],
        'delete' => [
            'name' => 'general.delete',
            'message' => 'bulk_actions.message.delete',
            'path' =>  ['group' => 'inventory', 'type' => 'modifiers'],
            'type' => '*',
            'permission' => 'delete-inventory-modifiers',
        ],
    ];

    public function destroy($request)
    {

        $items = $this->getSelectedRecords($request);
        foreach ($items as $item) {
            try {
                $this->dispatch(new DeleteModifiers($item));
            } catch (\Exception $e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }
}
