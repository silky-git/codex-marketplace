<?php

namespace Modules\Pos\Jobs;

use App\Abstracts\Job;
use App\Traits\Documents;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Common\Item;
use Illuminate\Support\Facades\DB;
use Modules\Pos\Models\SalesPromotion;
use Modules\Pos\Models\SalesPromotionDay;
use Modules\Pos\Models\SalesPromotionItem;

class UpdateSalePromotion extends Job implements ShouldCreate
{
    use Documents;

    protected $promotion;
    protected $request;

    public function __construct($promotionID , $request) {
        $this->promotion = SalesPromotion::find($promotionID);
        $this->request = $request;
    }

    public function handle(): SalesPromotion
    {

        DB::transaction(function () {

            $data = $this->request->all();
            $data['company_id'] = company_id();

            $this->promotion->update($data);

            // Delete current items
            SalesPromotionItem::where('promotion_id', $this->promotion->id)->delete();

            $items = $this->request->get('items_ids');
            foreach ($items as $key => $promotionItem) {
                $item = Item::find($promotionItem);
                $SalePromotionItemsRequest = [
                    'promotion_id' => $this->promotion->id,
                    'item_id' => $promotionItem,
                    'price_in_promotion' => $item->sale_price - ($item->sale_price * ($data['discount_percentage'] / 100)),
                ];
                $this->dispatch(new CreateSalePromotionItems($SalePromotionItemsRequest));
            }
            // Delete current days
            SalesPromotionDay::where('promotion_id', $this->promotion->id)->delete();

            $days = $this->request->get('days');
            foreach ($days as $day) {
                $SalePromotionDaysRequest = [
                    'promotion_id' => $this->promotion->id,
                    'day' => $day,
                ];

                $this->dispatch(new CreateSalePromotionDays($SalePromotionDaysRequest));
            }
        });

        return $this->promotion;
    }
}
