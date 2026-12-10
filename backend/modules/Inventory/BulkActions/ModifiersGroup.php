<?php

namespace Modules\Inventory\BulkActions;

use App\Abstracts\BulkAction;
use Modules\Inventory\Jobs\Modifiers\DeleteModifiers;
use Modules\Inventory\Models\ModifierGroup as ModifiersGroups;


class ModifiersGroup extends BulkAction
{
    public $model = ModifiersGroups::class;

    public $text = 'inventory::general.modifiers-group';

    public $path = [
        'group' => 'inventory',
        'type' => 'modifiers-group',
    ];

    public $actions = [

        'enable' => [
            'name' => 'general.enable',
            'message' => 'bulk_actions.message.enable',
            'path' =>  ['group' => 'inventory', 'type' => 'modifiers-group'],
            'type' => '*',
            'permission' => 'update-inventory-modifiers',
        ],
        'disable' => [
            'name' => 'general.disable',
            'message' => 'bulk_actions.message.disable',
            'path' =>  ['group' => 'inventory', 'type' => 'modifiers-group'],
            'type' => '*',
            'permission' => 'update-inventory-modifiers',
        ],
        'delete' => [
            'name' => 'general.delete',
            'message' => 'bulk_actions.message.delete',
            'path' =>  ['group' => 'inventory', 'type' => 'modifiers-group'],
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
