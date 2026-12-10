<?php

namespace App\Jobs\Banking;

use App\Abstracts\Job;
use App\Traits\Modules;
use App\Interfaces\Job\ShouldDelete;
use Modules\CostCenters\Jobs\CostCenter\DeleteCostCenterLedger;

class DeleteTransaction extends Job implements ShouldDelete
{
    use Modules;

    public function handle(): bool
    {
        $this->authorize();

        \DB::transaction(function () {
            $this->model->recurring()->delete();
            $this->model->delete();

            $alias = 'cost-centers';
            if ($this->moduleIsEnabled($alias)) {
                $this->dispatch(new DeleteCostCenterLedger($this->model, $this->request));
            }
        });

        return true;
    }

    /**
     * Determine if this action is applicable.
     */
    public function authorize(): void
    {
        if ($this->model->reconciled) {
            $message = trans('messages.warning.reconciled_tran');

            throw new \Exception($message);
        }

        if ($this->model->isTransferTransaction()) {
            throw new \Exception('Unauthorized');
        }
    }
}
