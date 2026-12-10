<?php

namespace Modules\Pos\Jobs;
use App\Abstracts\JobShouldQueue;
use Modules\Pos\Services\DeliverectService;

class SyncDeliverectProducts extends JobShouldQueue
{

    protected $companyID;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($companyID)
    {
        $this->companyID = $companyID;
    }
    public function handle()
    {
        $deliverectService = app(DeliverectService::class);
        $deliverectService->insertProductsToDeliverect($this->companyID);
    }
}
