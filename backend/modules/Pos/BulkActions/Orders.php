<?php

namespace Modules\Pos\BulkActions;

use App\Abstracts\BulkAction;
use App\Events\Document\DocumentCancelled;
use App\Jobs\Document\DeleteDocument;
use Exception;
use Modules\Pos\Models\Order as Document;

class Orders extends BulkAction
{
    public $model = Document::class;

    public $text = 'pos::general.orders';

    public $path = [
        'group' => 'credit-debit-notes',
        'type'  => 'credit-notes',
    ];

    public $actions = [
        // 'cancelled' => [
        //     'icon'       => 'cancel',
        //     'name'       => 'general.cancel',
        //     'message'    => 'pos::bulk_actions.message.cancelled',
        //     'permission' => 'update-pos-orders',
        // ],
        // 'delete'    => [
        //     'icon'       => 'delete',
        //     'name'       => 'general.delete',
        //     'message'    => 'pos::bulk_actions.message.delete',
        //     'permission' => 'delete-pos-orders',
        // ],
    ];

    public function cancelled($request)
    {
        $orders = $this->getSelectedRecords($request);

        foreach ($orders as $order) {
            event(new DocumentCancelled($order));
        }
    }

    public function destroy($request)
    {
        $orders = $this->getSelectedRecords($request);

        foreach ($orders as $order) {
            try {
                $this->dispatch(new DeleteDocument($order));
            } catch (Exception $e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }
}
