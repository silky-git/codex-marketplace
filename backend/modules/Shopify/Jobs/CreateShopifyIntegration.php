<?php

namespace Modules\Shopify\Jobs;

use App\Abstracts\Job;
use Modules\Shopify\Models\ShopifyIntegration;

class CreateShopifyIntegration extends Job
{
    protected $request;

    /**
     * Create a new job instance.
     *
     * @param  $request
     */
    public function __construct($request)
    {
        $this->request = $this->getRequestInstance($request);
    }

    /**
     * Execute the job.
     *
     * @return mixed
     */
    public function handle()
    {
        $shopify_integration = ShopifyIntegration::create($this->request->all());

        return $shopify_integration;
    }
}
