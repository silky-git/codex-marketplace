<?php

namespace Modules\CostCenters\Events\CostCenter;

use Illuminate\Queue\SerializesModels;
use Modules\CostCenters\Models\CostCenter;

class CostCenterUpdated
{
    use SerializesModels;

    /**
     * The cost_center instance.
     *
     * @var \Modules\CostCenters\Models\CostCenter
     */
    public $cost_center;

    public $request;

    /**
     * Create a new event instance.
     *
     * @param \Modules\CostCenters\Models\CostCenter $cost_center
     * @param $request
     * @return void
     */
    public function __construct($cost_center, $request)
    {
        $this->cost_center = $cost_center;
        $this->request = $request;
    }
}
