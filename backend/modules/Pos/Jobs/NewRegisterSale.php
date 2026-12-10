<?php

namespace Modules\Pos\Jobs;

// use App\Abstracts\Event;
use App\Abstracts\Job;
use App\Traits\Documents;
use Illuminate\Support\Facades\Auth;
use Modules\Pos\Models\CashRegisterTransaction;

class NewRegisterSale extends Job
{
    use Documents;

    protected $document;

    protected $request;

    public function __construct($document, $request)
    {
        $this->document = $document;
        $this->request = $this->getRequestInstance($request);
    }


    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function handle()
    {
        if(!Request()->routeIs('deliverect-order')){
        \DB::transaction(function () {
            foreach ($this->document->transactions as $transaction) {
                $shift =\DB::table('cash_registers')->where('user_id', Auth::user()->id)->where('status','open')->first();
                $this->model = CashRegisterTransaction::create([
                    'cash_registers_id'             =>      $shift->id,
                    'amount'                        =>      $transaction->amount,
                    'transaction_id'                =>      $transaction->id,
                    'document_id'                   =>      $this->document->id,
                    'type'                          =>      $transaction->type
                ]);
            }
        });

        return $this->model;
    }
    }
}
