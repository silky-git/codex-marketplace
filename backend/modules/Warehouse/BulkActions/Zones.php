<?php

namespace Modules\Warehouse\BulkActions;

use App\Abstracts\BulkAction;
use Modules\Warehouse\Jobs\Zones\DeleteZone;
use Modules\Warehouse\Models\WarehouseZone;

class Zones extends BulkAction
{
    public $model = WarehouseZone::class;

    public $text = 'warehouse::zones.name';

    public $path = [
        'group' => 'warehouse',
        'type' => 'zones',
    ];

    public $actions = [
        'delete'    => [
            'icon'       => 'delete',
            'name'       => 'general.delete',
            'message'    => 'pos::bulk_actions.message.delete',
            'permission' => 'delete-warehouse-zones',
        ],
    ];

    public function destroy($request)
    {
        $items = $this->getSelectedRecords($request);

        foreach ($items as $item) {
            try {
                $this->dispatch(new DeleteZone($item));
            } catch (\Exception $e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }
}
