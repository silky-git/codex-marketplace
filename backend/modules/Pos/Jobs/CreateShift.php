<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Modules\Pos\Models\CashRegister;
use Modules\Pos\Models\CashRegisterTransaction;

class CreateShift extends Job implements ShouldCreate
{
    public function handle()
    {
        \DB::transaction(function () {

            //merge the request with the user_id
            $this->request->merge([
                'user_id' => auth()->user()->id,
                'created_by' => auth()->user()->id,
            ]);
            
            $this->model = CashRegister::create($this->request->all());

            CashRegisterTransaction::create([
                'cash_registers_id'             =>      $this->model->id,
                'amount'                        =>      $this->request->amount,
                'type'                          =>      'open',
            ]);
        });

        return $this->model;
    }
}
