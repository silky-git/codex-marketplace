<?php

namespace App\Models\Document;

use App\Abstracts\Model;
use App\Traits\Currencies;
use Bkwld\Cloner\Cloneable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Inventory\Models\Bundle;
use Modules\Inventory\Models\Item;
use Modules\Inventory\Models\DocumentModifiers;
use phpDocumentor\Reflection\Types\Null_;
use App\Traits\HasTranslations;

class DocumentItem extends Model
{
    use Cloneable, Currencies, HasTranslations;

    protected $table = 'document_items';

    public $translatable = ['name'];

    protected $appends = ['discount','item_modifiers_ids'];

    protected $fillable = [
        'company_id',
        'type',
        'document_id',
        'item_id',
        'name',
        'description',
        'quantity',
        'price',
        'total',
        'tax',
        'discount_rate',
        'discount_type',
        'created_from',
        'created_by',
        'item_type',
        'status',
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

    /**
     * @var array
     */
    public $cloneable_relations = ['taxes', 'modifiers'];

    public static function boot()
    {
        parent::boot();

        static::retrieved(
            function ($model) {
                $model->setTaxIds();
            }
        );

        static::saving(
            function ($model) {
                $model->offsetUnset('tax_ids');
            }
        );
    }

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

    public function modifiers()
    {
        return $this->hasMany('Modules\Inventory\Models\DocumentModifiers', 'document_item_id', 'id');
    }

    public function scopeType(Builder $query, string $type)
    {
        return $query->where($this->qualifyColumn('type'), '=', $type);
    }

    public function scopeInvoice(Builder $query)
    {
        return $query->where($this->qualifyColumn('type'), '=', Document::INVOICE_TYPE);
    }

    public function scopeBill(Builder $query)
    {
        return $query->where($this->qualifyColumn('type'), '=', Document::BILL_TYPE);
    }

    public function inventory_history()
    {
        return $this->belongsTo('Modules\Inventory\Models\History', 'id', 'type_id');
    }

    public function scopeDebitNote(Builder $query)
    {
        return $query->where($this->qualifyColumn('type'), '=', Document::DEBIT_NOTE_TYPE);
    }

    public function scopeCreditNote(Builder $query)
    {
        return $query->where($this->qualifyColumn('type'), '=', Document::CREDIT_NOTE_TYPE);
    }

    public function getDiscountAttribute(): string
    {
        if (setting('localisation.percent_position', 'after') === 'after') {
            $text = ($this->discount_type === 'normal') ? $this->discount_rate . '%' : $this->discount_rate;
        } else {
            $text = ($this->discount_type === 'normal') ? '%' . $this->discount_rate : $this->discount_rate;
        }

        return $text;
    }

    public function inventoryItem()
    {
        return $this->belongsTo(Item::class, 'item_id','id');
    }

    public function getDiscountRateAttribute(float $value = 0)
    {
        $discount_rate = 0;

        switch (setting('localisation.discount_location', 'total')) {
            case 'no':
            case 'total':
                $discount_rate = 0;
                break;
            case 'both':
            case 'item':
                $discount_rate = $value;
                break;
        }

        return $discount_rate;
    }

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

    public function getItemModifiersIdsAttribute()
    {
        $document_modifier_ids = DocumentModifiers::where("document_item_id", $this->id)->pluck("id")->toArray();
        return $document_modifier_ids;
    }
}
