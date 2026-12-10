<?php

namespace Modules\Pos\Models;

use App\Abstracts\Model;

class SalesPromotionDay extends Model
{
    protected $table = 'sales_promotion_days';

    protected $fillable = ['promotion_id', 'day'];

    public function salePromotion()
    {
        return $this->belongsTo(SalesPromotion::class, 'promotion_id');
    }
}
