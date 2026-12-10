<?php

namespace App\Jobs\Banking;

use App\Abstracts\Job;
use App\Traits\Modules;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Models\Banking\Transaction;
use App\Interfaces\Job\ShouldCreate;
use App\Events\Banking\TransactionCreated;
use App\Events\Banking\TransactionCreating;
use Modules\CostCenters\Jobs\CostCenter\CreateCostCenterLedger;
use Modules\DoubleEntry\Models\AccountContact;

use function PHPUnit\Framework\isEmpty;

class CreateTransaction extends Job implements HasOwner, HasSource, ShouldCreate
{
    use Modules;

    public function handle(): Transaction
    {
        if (empty($this->request['de_account_id']) && isset($this->request['contact_id'])) {
            $this->request['de_account_id'] = AccountContact::where('contact_id', $this->request['contact_id'])->first()?->account_id;
        }
        event(new TransactionCreating($this->request));
       
        \DB::transaction(function () {
            $this->model = Transaction::create($this->request->all());

            // Upload attachment
            if ($this->request->file('attachment')) {
                foreach ($this->request->file('attachment') as $attachment) {
                    $media = $this->getMedia($attachment, 'transactions');

                    $this->model->attachMedia($media, 'attachment');
                }
            }

            // Recurring
            $this->model->createRecurring($this->request->all());

            $alias = 'cost-centers';
            if ($this->moduleIsEnabled($alias)) {
                if ($this->request->assign_cost_center == "true") {
                    $this->dispatch(new CreateCostCenterLedger($this->model, $this->request));
                }
            }
        });


        event(new TransactionCreated($this->model));

        return $this->model;
    }
}
