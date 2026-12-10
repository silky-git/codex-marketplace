<?php

namespace Modules\Pos\Models;

use App\Abstracts\Model;

class SalesPromotion extends Model
{
    protected $table = 'sales_promotions';

    protected $fillable = ['company_id', 'type', 'discount_percentage', 'start_date', 'end_date' , 'start_time' , 'end_time'];

    public function salePromotionDays()
    {
        return $this->hasMany(SalesPromotionDay::class,'promotion_id' ,'id');
    }

    public function salePromotionItems()
    {
        return $this->hasMany(SalesPromotionItem::class,'promotion_id' ,'id');
    }
}
