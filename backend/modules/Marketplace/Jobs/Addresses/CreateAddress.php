<?php

namespace Modules\Marketplace\Jobs\Addresses;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Modules\Marketplace\Models\Address;

class CreateAddress extends Job implements ShouldCreate
{

    public function handle()
    {
        $data=$this->request->all();
        if ($this->getAddressCount()==0){
            $data['defult']=1;
        }
        return Address::create($data);
    }

    public function getAddressCount(){
        $count=Address::where('company_id',company_id())->where( 'defult',1)->count();
        return $count;
    }

}
