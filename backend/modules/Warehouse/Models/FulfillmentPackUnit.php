<?php

namespace Modules\Warehouse\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;

class FulfillmentPackUnit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_fulfillment_id',
        'uom',
        'height',
        'width',
        'length',
        'weight',
        'is_fragile',
        'is_packed',
        'name',
    ];

    protected $appends = ['quantity'];
    
    /**
     * Get all of the items for the FulfillmentPackUnit
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function items()
    {
        return $this->hasMany(FulfillmentPackUnitItem::class, 'fulfillment_pack_unit_id');
    }

    /**
     * Counts item quantity
     * @return Attribute
     */
    public function quantity(): Attribute
    {
        return Attribute::make(
            get: function () {
                return array_reduce(collect($this->items)->toArray(), function ($sum, $itemTwo) {
                    return $sum + $itemTwo['quantity'];
                }, 0);
            },
        );
    }
    

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        // return \Modules\Warehouse\Database\Factories\FulfillmentPackUnit::new();
    }
}
