<?php

namespace Modules\CostCenters\Jobs\CostCenter;

use Modules\CostCenters\Models\CostCenterLedger;


class DeleteCostCenterLedger
{

    protected $transaction;

    public function __construct($transaction)
    {
        $this->transaction = $transaction;
    }

    /**
     * Execute the job.
     *
     * @return bool
     */
    public function handle()
    {
        $this->authorize();

        \DB::transaction(function () {
            $ledger = new CostCenterLedger();
            $ledger->where("ledgerable_id", $this->transaction->id)->delete();
        });

        // event(new AccountDeleted($this->transaction));

        return true;
    }

    /**
     * Determine if this action is applicable.
     *
     * @return void
     *
     * @throws \Exception
     */
    public function authorize()
    {
        return true;
    }
}
