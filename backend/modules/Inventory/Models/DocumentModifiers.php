<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use App\Traits\Currencies;
use Bkwld\Cloner\Cloneable;
use Illuminate\Database\Eloquent\Builder;
use Modules\Inventory\Models\Bundle;

class DocumentModifiers extends Model
{
    use Cloneable, Currencies;

    protected $table = 'document_modifiers';

    // protected $appends = ['discount'];

    protected $fillable = [
        'company_id',
        'document_id',
        'document_item_id',
        'modifier_id',
        'type',
        'name',
        'quantity',
        'price',
        'discount',
        'tax',
        'total',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'price' => 'double',
        'total' => 'double',
        'tax' => 'double',
    ];

    public function document()
    {
        return $this->belongsTo('App\Models\Document\Document')->withoutGlobalScope('App\Scopes\Document');
    }

    public function item()
    {

        if(($this->item_type == 'bundle')){
            return $this->belongsTo(Bundle::class,'item_id','id')->withDefault(['name' => trans('general.na')]);
        }else{
            return $this->belongsTo('App\Models\Common\Item')->withDefault(['name' => trans('general.na')]);
        }
   
    }

    public function taxes()
    {
        return $this->hasMany('App\Models\Document\DocumentItemTax', 'document_item_id', 'id');
    }

    public function modifier_taxes()
    {
        return $this->hasMany('Modules\Inventory\Models\DocumentModifierTaxes', 'document_modifier_id', 'id');
    }

    // public function scopeType(Builder $query, string $type)
    // {
    //     return $query->where($this->qualifyColumn('type'), '=', $type);
    // }

    // public function scopeInvoice(Builder $query)
    // {
    //     return $query->where($this->qualifyColumn('type'), '=', Document::INVOICE_TYPE);
    // }

    // public function scopeBill(Builder $query)
    // {
    //     return $query->where($this->qualifyColumn('type'), '=', Document::BILL_TYPE);
    // }

    // public function getDiscountAttribute(): string
    // {
    //     if (setting('localisation.percent_position', 'after') === 'after') {
    //         $text = ($this->discount_type === 'normal') ? $this->discount_rate . '%' : $this->discount_rate;
    //     } else {
    //         $text = ($this->discount_type === 'normal') ? '%' . $this->discount_rate : $this->discount_rate;
    //     }

    //     return $text;
    // }

    // public function getDiscountRateAttribute(float $value = 0)
    // {
    //     $discount_rate = 0;

    //     switch (setting('localisation.discount_location', 'total')) {
    //         case 'no':
    //         case 'total':
    //             $discount_rate = 0;
    //             break;
    //         case 'both':
    //         case 'item':
    //             $discount_rate = $value;
    //             break;
    //     }

    //     return $discount_rate;
    // }

    /**
     * Convert tax to Array.
     */
    public function setTaxIds()
    {
        $tax_ids = [];

        foreach ($this->taxes as $tax) {
            $tax_ids[] = (string) $tax->tax_id;
        }

        $this->setAttribute('tax_ids', $tax_ids);
    }

    public function onCloning($src, $child = null)
    {
        unset($this->tax_ids);
    }
}
