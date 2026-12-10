<?php

namespace Modules\Warehouse\Models;

use App\Abstracts\Model;
use App\Models\Document\DocumentItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Inventory\Models\Item;
use Modules\Warehouse\Enums\FulfillmentItemStatus;

class DocumentFulfillmentItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_fulfillment_id',
        'document_item_id',
        'quantity',
        'picked_quantity',
        'status',
        'issue_note',
        'location_name',
        'document_item_type',
    ];

    protected $appends = ['name', 'barcode', 'description', 'image', 'quantity_that_can_be_packed'];

    /**
     * Get all of the document_items for the DocumentFulfillmentItem
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function document_items()
    {
        return $this->morphTo('document_item');
    }

    /**
     * Get all of the pack_unit_items for the DocumentFulfillmentItem
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pack_unit_items()
    {
        return $this->hasMany(FulfillmentPackUnitItem::class, 'document_fulfillment_item_id');
    }

    /**
     * Get Item Name
     * @return Attribute
     */
    public function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->document_items()->where('id', $this->document_item_id)->first()?->name,
        );
    }

    /**
     * Get Item Barcode
     * @return Attribute
     */
    public function barcode(): Attribute
    {
        return Attribute::make(
            get: function () {
                $item_id = $this->document_items()->where('id', $this->document_item_id)->value('item_id');
                return Item::where('item_id', $item_id)->first()?->barcode;
            }
        );
    }

    /**
     * Get Item Description
     * @return Attribute
     */
    public function description(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->document_items()->where('id', $this->document_item_id)->first()?->description,
        );
    }

    /**
     * Get Item Image
     * @return Attribute
     */
    public function image(): Attribute
    {
        return Attribute::make(
            get: function () {
                $doc_item = $this->document_items()
                    ->where('id', $this->document_item_id)
                    ->first();

                return (!is_null($doc_item)) ? $doc_item->load('item')->item?->img : null;
            },
        );
    }

    /**
     * Get Item Name
     * @return Attribute
     */
    public function quantityThatCanBePacked(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->picked_quantity - (collect($this->pack_unit_items)->sum('quantity') ?? 0);
            }
        );
    }

    ## QUERY SCOPES
    /**
     * Scope a query to get all items without issues.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithoutIssues($query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->whereNot('status', FulfillmentItemStatus::ISSUE->value);
    }
    /**
     * Scope a query to get all items with specific status.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  \Modules\Warehouse\Enums\FulfillmentItemStatus $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithStatus($query, FulfillmentItemStatus $status): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('status', $status->value);
    }


    /**
     * Scope a query to get all items with a group of status.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  Array $statuses
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithStatuses($query, array $statuses): \Illuminate\Database\Eloquent\Builder
    {
        return $query->whereIn('status', $statuses);
    }

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        // return \Modules\Warehouse\Database\Factories\DocumentFulfillmentItem::new();
    }
}
