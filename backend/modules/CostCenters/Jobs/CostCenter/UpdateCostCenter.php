<?php

namespace Modules\CostCenters\Jobs\CostCenter;

use App\Abstracts\Job;
use Modules\CostCenters\Models\CostCenter;
use Modules\CostCenters\Events\CostCenter\CostCenterUpdated;

class UpdateCostCenter extends Job
{

    protected $request;

    /**
     * The account instance.
     *
     * @var \Modules\CostCenters\Models\CostCenter
     */
    protected $cost_center;

    /**
     * Create a new job instance.
     *
     * @param \Modules\CostCenters\Models\CostCenter $cost_center
     * @param $request
     * @return void
     */
    public function __construct($cost_center, $request)
    {
        $this->cost_center = $cost_center;
        $this->request = $this->getRequestInstance($request);
    }

    /**
     * Execute the job.
     *
     * @return CostCenter
     */
    public function handle()
    {
        $this->authorize();

        \DB::transaction(function () {
            if ($this->request['is_sub_account'] == 'false' && $this->cost_center->parent_id) {
                $this->request['parent_id'] = 0;
            }

            $this->request['parent_id'] = $this->request['parent_id'] ??  0;

            $this->cost_center->update($this->request->all());
        });

        event(new CostCenterUpdated($this->cost_center, $this->request));

        return $this->cost_center;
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
        //    Todo: Check if this is needed for cost centers when deleting
        return true;
    }

    /**
     * Gets relationship with other models.
     *
     * @return array
     */
    public function getRelationships()
    {
    }
}
