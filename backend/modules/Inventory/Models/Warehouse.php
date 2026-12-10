<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use App\Models\Auth\User;
use App\Traits\HasTranslations;
use App\Scopes\Warehouse as Scope;
use App\Utilities\Str;
use Bkwld\Cloner\Cloneable;
use Modules\Inventory\Database\Factories\Warehouse as WarehouseFactory;
use Modules\Inventory\Models\Item;
use Modules\Inventory\Models\History;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Warehouse\Models\BinLocation;
use App\Builders\Warehouse as Builder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;

class Warehouse extends Model
{
    use Cloneable, HasFactory, HasTranslations;

    protected $table = 'inventory_warehouses';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['company_id', 'address', 'country', 'city', 'zip_code', 'state', 'parent_id', 'description', 'email', 'enabled', 'name', 'phone', 'created_from', 'created_by','latitude','longitude','coverage_rang'];

    /**
     * Sortable columns.
     *
     * @var array
     */
    public $sortable = ['name', 'email', 'phone', 'enabled', 'description'];

    /**
     * Clonable relationships.
     *
     * @var array
     */
    public $cloneable_relations = ['items'];


    public $translatable = ['name'];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'enabled' => 'boolean',
    ];



    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        // static::created(function ($warehouse) {
        //     info('created', [$warehouse]);
        //     user()->warehouses()->attach($warehouse->id,  ['company_id' => company_id()]);
        // });

        // static::updated(function ($warehouse) {
        //     user()->warehouses()->attach($warehouse->id,  ['company_id' => company_id()]);
        // });

        static::addGlobalScope('users', function (EloquentBuilder $builder) {
        $builder->whereIn('id' , getUserAllowedWarehouseIds());
        });
    }


    public function warehouses()
    {
        return $this->hasMany(Warehouse::class, 'parent_id')->withSubWarehouse();
    }

    public function sub_warehouses()
    {
        return $this->hasMany(Warehouse::class, 'parent_id')->withSubWarehouse()->with('warehouses')->orderBy('name');
    }

    public function items()
    {
        return $this->hasMany('Modules\Inventory\Models\Item', 'warehouse_id', 'id');
    }

    public function histories()
    {
        return $this->hasMany('Modules\Inventory\Models\History', 'warehouse_id', 'id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function getCoreItemsAttribute()
    {
        $items = null;

        foreach ($this->items as $key => $inventory_item) {
            if (!$inventory_item->item->id) {
                continue;
            }

            $items[$key] = $inventory_item->item;
        }

        return $items;
    }

    /**
     * Scope gets only parent categories.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithSubWarehouse($query)
    {
        return $query->withoutGlobalScope(new Scope);
    }

    public function getItemPaginationAttribute()
    {
        return Item::where('warehouse_id', $this->id)->collect();
    }

    public function getHistoryPaginationAttribute()
    {
        return History::where('warehouse_id', $this->id)->collect();
    }

    public function getDefaultWarehouseAttribute()
    {
        return (setting('inventory.default_warehouse', 1) == $this->id) ? true : false;
    }

    public function getInitialsAttribute($value)
    {
        return Str::getInitials($this->name);
    }

    public function binLocations()
    {
        return $this->hasMany(BinLocation::class, 'warehouse_id');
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
            'url' => route('inventory.warehouses.show', $this->id),
            'permission' => 'read-inventory-warehouses',
        ];

        $actions[] = [
            'title' => trans('general.edit'),
            'icon' => 'edit',
            'url' => route('inventory.warehouses.edit', $this->id),
            'permission' => 'update-inventory-warehouses',
        ];

        $actions[] = [
            'title' => trans('general.duplicate'),
            'icon' => 'file_copy',
            'url' => route('inventory.warehouses.duplicate', $this->id),
            'permission' => 'create-inventory-warehouses',
        ];

        $actions[] = [
            'type' => 'delete',
            'title' => trans_choice('inventory::general.warehouses', 1),
            'icon' => 'delete',
            'route' => 'inventory.warehouses.destroy',
            'permission' => 'delete-inventory-warehouses',
            'model' => $this,
        ];

        return $actions;
    }

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return WarehouseFactory::new();
    }

    public function parentWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'parent_id');
    }

    public function getSpoilageWarehouseAttribute()
    {
        return (setting('inventory.spoilage_warehouse', 1) == $this->id) ? true : false;
    }
}
