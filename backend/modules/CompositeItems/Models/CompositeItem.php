<?php

namespace Modules\CompositeItems\Models;

use App\Traits\Media;
use App\Abstracts\Model;
use App\Traits\Currencies;
use Bkwld\Cloner\Cloneable;
use Illuminate\Database\Eloquent\Builder;
use Modules\Inventory\Models\ItemModifier;
use Modules\Inventory\Models\ModifierGroup;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CompositeItem extends Model
{
    use Cloneable, Currencies, HasFactory, Media;

    protected $table = 'composite_items_composite_items';

    protected $appends = ['item_name', 'modifier_group_ids'];

    public $types = ['pre_prepared', 'prepare_on_demand'];


    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */

    protected $fillable = [
        'company_id',
        'item_id',
        'sku',
        'barcode',
        'unit',
        'returnable',
        'track_inventory',
        'created_from',
        'created_by',
        'type',
    ];

    /**
     * Sortable columns.
     *
     * @var array
     */
    protected $sortable = ['name', 'category', 'sale_price', 'purchase_price', 'enabled'];

    public function item()
    {
        return $this->belongsTo('App\Models\Common\Item');
    }

    public function composite_items()
    {
        return $this->hasMany('Modules\CompositeItems\Models\Item', 'composite_item_id', 'id');
    }

    public function scopeCanTrack(Builder $query)
    {
        return $query->where('track_inventory', '=', '1');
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
            'title' => trans('general.edit'),
            'icon' => 'edit',
            'url' => route('composite-items.composite-items.edit', $this->id),
            'permission' => 'update-composite-items-composite-items',
        ];

        $actions[] = [
            'type' => 'delete',
            'title' => trans_choice('composite-items::general.composite-items', 1),
            'icon' => 'delete',
            'route' => 'composite-items.composite-items.destroy',
            'permission' => 'delete-composite-items-composite-items',
            'model' => $this,
        ];

        return $actions;
    }

    public function getItemNameAttribute()
    {
        return optional($this->item()->pluck('name'))[0];
    }

    public function getModifierGroupIdsAttribute()
    {
        return ItemModifier::where('item_id', $this->item_id)
            ->distinct()
            ->pluck('modifier_group_id')
            ->toArray();
    }
}
