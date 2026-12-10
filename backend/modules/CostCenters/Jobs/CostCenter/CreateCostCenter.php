<?php

namespace Modules\CostCenters\Jobs\CostCenter;

use Modules\CostCenters\Models\CostCenter;
use App\Abstracts\Job;
use Modules\CostCenters\Events\CostCenter\CostCenterCreated;

class CreateCostCenter extends Job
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
     * @param $request
     * @return void
     */
    public function __construct($request)
    {
        $this->request = $this->getRequestInstance($request);
    }

    /**
     * Execute the job.
     *
     * @return CostCenter
     */
    public function handle()
    {

        \DB::transaction(function () {

            $this->request->merge([
                'parent_id' => $this->request->get('parent_id') ?? 0,
            ]);

            $this->cost_center = CostCenter::create($this->request->all());
        });

        event(new CostCenterCreated($this->cost_center));

        return $this->cost_center;
    }
}
