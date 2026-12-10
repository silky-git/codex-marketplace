<?php

namespace Modules\Warehouse\Models;

use App\Abstracts\Model;
use App\Models\Document\DocumentItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class FulfillmentPackUnitItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_fulfillment_id',
        'document_fulfillment_item_id',
        'fulfillment_pack_unit_id',
        'quantity',
    ];

    protected $appends = ['item_id', 'item_name'];

    /**
     * Get all of the pack_units for the FulfilmentPackUnitItem
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pack_units()
    {
        return $this->hasMany(FulfillmentPackUnit::class, 'id', 'fulfillment_pack_unit_id');
    }

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        // return \Modules\Warehouse\Database\Factories\FulfillmentPackUnitItem::new();
    }


    protected function getItemIdAttribute()
    {
        $itemId = null;
        $fulfillmentItem = DocumentFulfillmentItem::where('id', $this->document_fulfillment_item_id)->first();
        if (isset($fulfillmentItem)) {
            $itemId = DocumentItem::where('id', $fulfillmentItem->document_item_id)->with(
                'item:id,name'
            )->first()->item->id ?? null;
        }

        return $itemId;
    }

    protected function getItemNameAttribute()
    {
        $itemName = null;
        $fulfillmentItem = DocumentFulfillmentItem::where('id', $this->document_fulfillment_item_id)->first();
        if (isset($fulfillmentItem)) {
            $itemName = DocumentItem::where('id', $fulfillmentItem->document_item_id)->with(
                'item:id,name'
            )->first()->item->name ?? null;
        }

        return $itemName;
    }
}
