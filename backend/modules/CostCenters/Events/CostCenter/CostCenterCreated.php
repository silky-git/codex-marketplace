<?php

namespace Modules\CostCenters\Events\CostCenter;

use Illuminate\Queue\SerializesModels;
use Modules\CostCenters\Models\CostCenter;

class CostCenterCreated
{
    use SerializesModels;

    /**
     * The account instance.
     *
     * @var \Modules\CostCenters\Models\CostCente
     */
    public $cost_center;

    /**
     * Create a new event instance.
     *
     * @param \Modules\CostCenters\Models\CostCente $cost_center
     * @return void
     */
    public function __construct($cost_center)
    {
        $this->account = $cost_center;
    }
}
