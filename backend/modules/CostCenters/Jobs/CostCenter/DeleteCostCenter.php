<?php

namespace Modules\CostCenters\Jobs\CostCenter;

use Modules\CostCenters\Models\CostCenterLedger;


class DeleteCostCenter
{

    /**
     * The cost_center instance.
     *
     * @var \Modules\CostCenters\Models\CostCenter
     */
    protected $cost_center;

    /**
     * Create a new job instance.
     *
     * @param \Modules\CostCenters\Models\CostCenter $cost_center
     * @return void
     */
    public function __construct($cost_center)
    {
        $this->cost_center = $cost_center;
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
            $this->cost_center->delete();
        });

        // event(new AccountDeleted($this->cost_center));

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

        $check_validation =  CostCenterLedger::where("cost_center_id", $this->cost_center->id)->count();
        if ((count($this->cost_center->children) != 0 || $check_validation != 0)) {
            $message = trans("cost-centers::general.cant_delete");

            throw new \Exception($message);
        }
        return true;
    }
}
