<?php

namespace Modules\CostCenters\Jobs\CostCenter;

use App\Abstracts\Job;
use App\Models\Banking\Transaction;
use App\Interfaces\Job\ShouldCreate;
use Carbon\Carbon;
use Modules\CostCenters\Models\CostCenterLedger;

class CreateCostCenterLedger extends  Job implements ShouldCreate
{

    protected $transaction;

    protected $ledger;

    public function __construct(Transaction $transaction, $request)
    {
        $this->transaction = $transaction;
        $this->request = $this->getRequestInstance($request);
    }

    /**
     * Execute the job.
     *
     * @return \Modules\DoubleEntry\Models\Ledger
     */
    public function handle()
    {
        $this->prepareRequest();
        \DB::transaction(function () {
            $items = $this->request->get('items');
            $this->ledger = CostCenterLedger::insert($items);
        });

        return $this->ledger;
    }

    protected function prepareRequest()
    {
        $class = new CostCenterLedger();

        $request = $this->request;

        $items = $this->request->get('items');
        $transaction_id = $this->transaction->id;
        $account_id = $this->transaction->account_id;
        $items = array_map(function ($item) use ($class, $request, $transaction_id, $account_id) {
            return [
                'company_id' => company_id(),
                "account_id" => (int) $request->de_account_id,
                "cost_center_id" => (int) $item["cost_center_id"],
                'ledgerable_type' => get_class($class),
                'ledgerable_id' => $transaction_id,
                "issued_at" => Carbon::now()->format('Y-m-d'),
                'entry_type' => $request->type,
                'precentage' => $item['precentage'],
                'credit' => $request->type == 'income' ? $item['amount'] : 0,
                'debit' => $request->type == 'expense' ? $item['amount'] : 0,
                "reference" => $request->reference,
                "notes" => $request->type,
            ];
        }, $items);

        $this->request->merge([
            'items' => $items,
        ]);
    }
}
