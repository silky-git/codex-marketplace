<?php

namespace App\Jobs\Operator\Auth;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldUpdate;
use App\Models\Kpi\Auth\OperatorCompany;
use App\Models\Kpi\Auth\Operator as OperatorUser;

class UpdateOperatorUser extends Job implements HasOwner, HasSource, ShouldUpdate
{

    protected $companies;

    public function __construct($request, $operator)
    {
        $this->model = OperatorUser::find($operator);
        $this->request = $request;
    }

    public function handle()
    {
        $this->prepareRequest();
        
        \DB::transaction(function () {

            OperatorCompany::withoutGlobalScopes()->where('operator_id', $this->model->id)->delete();
    
            foreach ($this->companies as $company_id) {
    
                $operatorCompany = new OperatorCompany();
    
                $operatorCompany->operator_id = $this->request->id;
    
                $operatorCompany->company_id = $company_id;
    
                $operatorCompany->save();
            }

        });

        return $this->model;
    }

    protected function prepareRequest()
    {
        $this->companies = $this->request->operator_companies;
    }
}
