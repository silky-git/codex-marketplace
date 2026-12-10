<?php

namespace Modules\CostCenters\BulkActions;

use App\Abstracts\BulkAction;
use Modules\DoubleEntry\Models\Account;
use Modules\CostCenters\Models\CostCenter;
use Modules\DoubleEntry\Jobs\Account\DeleteAccount;
use Modules\DoubleEntry\Jobs\Account\UpdateAccount;
use Modules\CostCenters\Jobs\CostCenter\DeleteCostCenter;
use Modules\CostCenters\Jobs\CostCenter\UpdateCostCenter;

class CostCenters extends BulkAction
{
    public $model = CostCenter::class;

    public $text = 'cost-centers::general.title';

    public function __construct()
    {
        $this->text = trans_choice($this->text, 2);
    }

    public $path = [
        'group' => 'cost-centers',
        'type' => 'CostCenters',
    ];

    public $actions = [
        'enable' => [
            'icon' => 'check_circle',
            'name' => 'general.enable',
            'message' => 'bulk_actions.message.enable',
            'path' => ['group' => 'double-entry', 'type' => 'chart-of-accounts'],
            'type' => '*',
            'permission' => 'update-cost-centers-main',
        ],
        'disable' => [
            'name' => 'general.disable',
            'message' => 'bulk_actions.message.disable',
            'permission' => 'update-cost-centers-main',
        ],
        'delete' => [
            'icon' => 'delete',
            'name' => 'general.delete',
            'message' => 'bulk_actions.message.delete',
            'permission' => 'delete-cost-centers-main',
        ],
    ];

    public function enable($request)
    {
        $cost_centers = $this->getSelectedRecords($request);

        foreach ($cost_centers as $cost_center) {
            try {
                $this->dispatch(new UpdateCostCenter($cost_center, ['enabled' => 1]));
            } catch (\Exception $e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }

    public function disable($request)
    {
        $cost_centers = $this->getSelectedRecords($request);

        foreach ($cost_centers as $cost_center) {
            try {
                $this->dispatch(new UpdateCostCenter($cost_center, ['enabled' => 0]));
            } catch (\Exception $e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }

    public function destroy($request)
    {
        $cost_centers = $this->getSelectedRecords($request);

        foreach ($cost_centers as $cost_center) {
            try {
                $this->dispatch(new DeleteCostCenter($cost_center));
            } catch (\Exception $e) {
                flash($e->getMessage())->error()->important();
            }
        }
    }
}
