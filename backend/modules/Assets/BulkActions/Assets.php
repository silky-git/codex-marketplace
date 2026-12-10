<?php

namespace Modules\Assets\BulkActions;

use App\Abstracts\BulkAction;
use Modules\Assets\Jobs\DeleteAsset;
use Modules\Assets\Models\Asset;

class Assets extends BulkAction
{
    public $model = Asset::class;

    public $actions = [
        'delete' => [
            'name' => 'general.delete',
            'message' => 'bulk_actions.message.delete',
            'permission' => 'delete-assets-assets',
        ],
    ];

    public function destroy($request)
    {
        $items = $this->getSelectedRecords($request);

        foreach ($items as $item) {
            try {
                $this->dispatch(new DeleteAsset($item));
            } catch (\Exception $e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }
}
