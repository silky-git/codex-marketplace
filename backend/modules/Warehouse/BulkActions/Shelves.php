<?php

namespace Modules\Warehouse\BulkActions;

use App\Abstracts\BulkAction;
use Modules\Warehouse\Jobs\Shelves\DeleteShelve;
use Modules\Warehouse\Models\WarehouseShelve;

class Shelves extends BulkAction
{
    public $model = WarehouseShelve::class;

    public $text = 'warehouse::shelves.name';

    public $path = [
        'group' => 'warehouse',
        'type' => 'shelves',
    ];

    public $actions = [
        'delete' => [
            'icon' => 'delete',
            'name' => 'general.delete',
            'message' => 'pos::bulk_actions.message.delete',
            'permission' => 'delete-warehouse-shelves',
        ],
    ];

    public function destroy($request)
    {
        $items = $this->getSelectedRecords($request);

        foreach ($items as $item) {
            try {
                $this->dispatch(new DeleteShelve($item));
            } catch (\Exception$e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }
}
