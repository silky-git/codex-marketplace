<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use App\Jobs\Document\CreateDocumentHistory;
use App\Models\Document\Document;
use App\Traits\Documents;
use Illuminate\Support\Facades\DB;


class CreatePendingOrderPayment extends Job implements ShouldCreate
{
    use Documents;

    public function handle()
    {
        DB::transaction(function () {

            $this->model = Document::where('order_number', $this->request['invoice_number'])->where('type', 'pos-order')->where('status', 'pending')->first();

            if (isset($this->request['payments']) && $this->request['payments'][0]['type'] != "pay-tabs") {
                $this->dispatch(new CreateOrderTransactions($this->model, $this->request));
                $this->dispatch(new NewRegisterSale($this->model, $this->request));
            }

            $this->model->update([
                'status' => 'processed'
            ]);

            $this->dispatch(new CreateDocumentHistory($this->model));
        });

        return $this->model;

    }
}
