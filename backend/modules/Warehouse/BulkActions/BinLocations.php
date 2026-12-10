<?php

namespace Modules\Warehouse\BulkActions;

use App\Abstracts\BulkAction;
use Modules\Warehouse\Models\BinLocation;

class BinLocations extends BulkAction
{
    public $model = BinLocation::class;

    public $text = 'warehouse::binLocations.name';

    public $path = [
        'group' => 'warehouse',
        'type' => 'binLocations',
    ];

    public $actions = [
        'delete' => [
            'icon' => 'delete',
            'name' => 'general.delete',
            'message' => 'pos::bulk_actions.message.delete',
            'permission' => 'delete-warehouse-bin-location',
        ],
    ];

    public function destroy($request)
    {
        $items = $this->getSelectedRecords($request);

        foreach ($items as $item) {
            try {
                $item->delete();
            } catch (\Exception $e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }
}
