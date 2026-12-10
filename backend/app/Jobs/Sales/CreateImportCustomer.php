<?php

namespace App\Jobs\Sales;

use App\Abstracts\Job;
use App\Http\Requests\Api\CreateImportCustomerRequest;
use Illuminate\Http\Request;
use App\Interfaces\Job\ShouldCreate;
use App\Jobs\Common\CreateContact;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CreateImportCustomer extends Job implements ShouldCreate
{
    protected $requests;

    public function __construct(CreateImportCustomerRequest $requests)
    {
        $this->requests = $requests;
    }

    public function handle()
    {
        $createdCustomers = [];

        if (!empty($this->requests->all())){
            DB::transaction(function () use (&$createdCustomers) {

            foreach ($this->requests->all() as $request) {
                    $request = new Request($request);

                    $model = $this->dispatch(new CreateContact($request));

                    $createdCustomers[] = $model;
                }
            });
        }else{
            throw new \Exception(trans('inventory::general.no_customers_found'));
        }

        return $createdCustomers;
    }
}
