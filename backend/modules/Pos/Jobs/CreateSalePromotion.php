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

class CreateSalePromotion extends Job implements ShouldCreate
{
    use Documents;


    public function handle()
    {

        \DB::transaction(function () {
            $data = $this->request->all();
            $data['company_id'] = company_id();
            $this->model = SalesPromotion::create($data);

            $items = $this->request->get('items_ids');
            foreach ($items as $key => $promotionItem) {
                $item = Item::find($promotionItem);
                $SalePromotionItemsRequest = [
                    'promotion_id' => $this->model->id,
                    'item_id' => $promotionItem,
                    'price_in_promotion' => $item->sale_price - ($item->sale_price * ($data['discount_percentage'] / 100)),
                ];
                $this->dispatch(new CreateSalePromotionItems($SalePromotionItemsRequest));
            }
            $days = $this->request->get('days');
            foreach ($days as $day) {
                $SalePromotionDaysRequest = [
                    'promotion_id' => $this->model->id,
                    'day' => $day,
                ];

                $this->dispatch(new CreateSalePromotionDays($SalePromotionDaysRequest));
            }
        });


        return $this->model;
    }
}
