<?php

namespace App\Jobs\Operator\Auth;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Kpi\Auth\OperatorCompany;
use App\Models\Kpi\Auth\Operator as OperatorUser;

class CreateOperatorUser extends Job implements HasOwner, HasSource, ShouldCreate
{

    protected $operator;

    protected $companies;

    public function handle()
    {
        $this->prepareRequest();

        \DB::transaction(function () {
    
            $this->model = OperatorUser::create($this->operator);
    
            // store operator companies
            foreach ($this->companies as $company_id) {
    
                $operatorCompany = new OperatorCompany();
    
                $operatorCompany->operator_id = $this->model->id;
    
                $operatorCompany->company_id = $company_id;
    
                $operatorCompany->save();
            }

        });

        return $this->model;
    }

    protected function prepareRequest()
    {
        $this->operator["name"] =$this->request->name;
        $this->operator['username'] = $this->request->username;
        $this->operator['email'] = $this->request->email;
        $this->operator['password'] = bcrypt($this->request->password);

        $this->companies = $this->request->operator_companies;
    }
}
