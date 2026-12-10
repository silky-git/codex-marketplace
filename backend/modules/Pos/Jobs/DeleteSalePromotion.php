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

class DeleteSalePromotion extends Job implements ShouldCreate
{
    use Documents;

    protected $promotion;

    public function __construct($promotionID)
    {
        $this->promotion = SalesPromotion::find($promotionID);
    }

    public function handle(): SalesPromotion
    {

        DB::transaction(function () {

            SalesPromotionItem::where('promotion_id', $this->promotion->id)->delete();
            SalesPromotionDay::where('promotion_id', $this->promotion->id)->delete();
            $this->promotion->delete();
        });

        return $this->promotion;
    }
}
