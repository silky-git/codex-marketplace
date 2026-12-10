<?php

namespace Modules\Pos\Models;

use App\Abstracts\Model;
use App\Models\Common\Item;

class SalesPromotionItem extends Model
{
    protected $table = 'sales_promotion_items';

    protected $fillable = ['promotion_id', 'item_id', 'price_in_promotion'];

    public function salePromotion()
    {
        return $this->belongsTo(SalesPromotion::class, 'promotion_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
