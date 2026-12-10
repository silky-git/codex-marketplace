<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Traits\Documents;
use Illuminate\Http\Request;
use Modules\Pos\Models\Order;
use App\Models\Common\Contact;
use Illuminate\Support\Carbon;
use App\Interfaces\Job\ShouldCreate;
use Illuminate\Support\Facades\Auth;
use App\Jobs\Document\CreateDocument;
use App\Models\Common\Item;
use App\Models\Document\Document as Document;
use Modules\CreditDebitNotes\Models\CreditNote;
use Modules\CreditDebitNotes\Jobs\Refund\CreateRefundTransaction;
use Modules\Pos\Models\SalesPromotion;
use Modules\Pos\Models\SalesPromotionItem;

class CreateSalePromotionItems extends Job implements ShouldCreate
{
    use Documents;

    public function handle()
    {
        $model = SalesPromotionItem::create($this->request->all());
        return $model;
    }
}
