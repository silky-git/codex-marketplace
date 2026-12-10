<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Bkwld\Cloner\Cloneable;
use Modules\Warehouse\Models\BinLocation;
use Modules\Pos\Models\ExhibitionsIntegration;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Warehouse\Models\BinLocationInventoryItems;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Inventory\Database\Factories\Item as ItemFactory;
use Modules\Inventory\Traits\InventoryStrategyTrait;

class Item extends Model
{
    use Cloneable, HasFactory, InventoryStrategyTrait;

    protected $table = 'inventory_items';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $appends = ['binlocation_ids', 'item_name', 'item_quantity'];

    protected $fillable = [
        'company_id',
        'default_warehouse',
        'item_id',
        'sku',
        'unit',
        'opening_stock',
        'opening_stock_value',
        'reserved_stock',
        'reorder_level',
        'vendor_id',
        'reorder_quantity',
        'batch_id',
        'bin_location_id',
        'expire_date',
        'production_date',
        'receive_date',
        'warehouse_id',
        'returnable',
        'barcode',
        'created_from',
        'created_by',
        'reorder_reminded',
        'reorder_type',
        'reorder_warehouse_id',
    ];

    public function item()
    {
        return $this->belongsTo('App\Models\Common\Item')->withDefault(['name' => trans('general.na')]);
    }
    public function getBinlocationIdsAttribute()
    {
        return $this->binLocations()->get()->pluck('id');
    }
    public function getItemNameAttribute()
    {
        return optional($this->item()->pluck('name'))[0];
    }
    public function getItemQuantityAttribute()
    {
        return $this->opening_stock_value . ' ' . $this->unit;
    }
    public function values()
    {
        return $this->hasMany('Modules\Inventory\Models\VariantValue');
    }

    public function warehouse()
    {
        return $this->belongsTo('Modules\Inventory\Models\Warehouse');
    }

    public function history()
    {
        return $this->belongsTo('Modules\Inventory\Models\History', 'item_id', 'item_id');
    }

    public function histories()
    {
        return $this->hasMany('Modules\Inventory\Models\History', 'item_id', 'item_id');
    }

    public function modifiers()
    {
        return $this->hasMany(Modifier::class, 'item_modifiers', 'item_id');
    }

    public function itemModifiers()
    {

        return $this->hasMany(ItemModifier::class, 'item_id');
    }

    /**
     * BinLocations relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function binLocations(): BelongsToMany
    {
        return $this->belongsToMany(BinLocation::class, BinLocationInventoryItems::class, 'inventory_item_id', 'bin_location_id');
    }

    public function binLocation()
    {
        return $this->belongsTo(BinLocation::class, 'bin_location_id', 'id');
    }
    /**
     * Get the line actions.
     *
     * @return array
     */
    public function getLineActionsAttribute()
    {
        $actions = [];

        $actions[] = [
            'title' => trans('general.show'),
            'icon' => 'visibility',
            'url' => route('inventory.items.show', $this->item_id),
            'permission' => 'read-inventory-items',
        ];

        $actions[] = [
            'title' => trans('general.edit'),
            'icon' => 'edit',
            'url' => route('inventory.items.edit', $this->item_id),
            'permission' => 'update-inventory-items',
        ];

        $actions[] = [
            'title' => trans('general.duplicate'),
            'icon' => 'file_copy',
            'url' => route('items.duplicate', $this->item_id),
            'permission' => 'create-common-items',
        ];

        $actions[] = [
            'type' => 'delete',
            'title' => trans_choice('general.items', 1),
            'icon' => 'delete',
            'route' => 'inventory.items.destroy',
            'permission' => 'delete-inventory-items',
            'model' => $this->item,
        ];

        if (user()->can('create-salla-settings')) {
            $actions[] = [
                'title' => trans('general.duplicate_to_salla'),
                'icon' => 'visibility',
                'url' => route('inventory.items.duplicate.to.salla', $this->id),
                'permission' => 'create-salla-settings',
            ];
        }

        if ($this->created_from == 'salla::ui') {
            unset($actions[2]);
            unset($actions[3]);
        }

        //NOTE: Exhibition Integration Declaration disabled for now (2021-09-14)
        //REASON: we can declare items at the one time only, so we don't need to declare items one by one
        // $e = ExhibitionsIntegration::where('company_id', company_id())->first();
        // $payload = json_decode(optional($e)->payload ?? "[]",true);
        // //get itemIds from payload
        // $itemIds = [];
        // if(!empty($payload)){
        // $itemIds = array_column($payload, 'itemId');
        // }

        // if (
        //     in_array((string) setting('pos.exhibition.enable_exhibition_integration', 0), ['true', '1'], true)
        //     &&
        //     $this->item->created_from == "exhibition-integration"
        //     &&
        //     $this->item->pos_items()->where("declared",0)->count() > 0
        //     &&
        //     in_array($this->item->sku, $itemIds)
        // ) {
        //     $actions[] = [
        //         'title' => "Exhibition Item Declaration",
        //         'icon' => 'sync',
        //         'url' => route('exhibitions.item-declaration', $this->item_id),
        //         'permission' => 'read-inventory-items',
        //     ];
        // }


        return $actions;
    }

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return ItemFactory::new();
    }

    /**
     * Get the current balance.
     *
     * @return string
     */
    /*
    public function getWarehouseIdAttribute()
    {
        $item_warehouse = $this->belongsTo('Modules\Inventory\Models\WarehouseItem', 'item_id', 'item_id')->first();

        return $item_warehouse->warehouse_id;
    }
    */

    /**
     * Get the item opening stock.
     *
     * @return string
     *
     */
    public function getTotalStockAttribute()
    {
        $total_stock = $this->opening_stock + $this->reserved_stock;

        return $total_stock;
    }

    public function batch()
    {
        return $this->belongsTo('Modules\Inventory\Models\InventoryItemBatch', 'batch_id');
    }
}
