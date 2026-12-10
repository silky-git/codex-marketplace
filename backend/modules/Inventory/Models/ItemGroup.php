<?php

namespace Modules\Inventory\Models;

use App\Traits\Media;
use App\Abstracts\Model;
use Bkwld\Cloner\Cloneable;
use Illuminate\Notifications\Notifiable;
use Modules\Marketplace\Models\MarketplaceCategory;
use Modules\Inventory\Database\Factories\ItemGroups;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ItemGroup extends Model
{
    use Cloneable, Notifiable, Media, HasFactory;

    protected $table = 'inventory_item_groups';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['company_id', 'name', 'description', 'category_id', 'enabled', 'created_from', 'created_by','marketplace_category_id'];

    /**
     * Sortable columns.
     *
     * @var array
     */
    public $sortable = ['name', 'description', 'enabled'];

    /**
     * Clonable relationships.
     *
     * @var array
     */
    public $cloneable_relations = ['items', 'variants', 'variant_values', 'modifiers', 'sideItems'];

    public function values()
    {
        return $this->hasMany('Modules\Inventory\Models\VariantValue');
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Setting\Category');
    }

    public function variants()
    {
        return $this->hasMany('Modules\Inventory\Models\ItemGroupVariant');
    }

    public function variant_values()
    {
        return $this->hasMany('Modules\Inventory\Models\ItemGroupVariantValue');
    }

    public function modifiers()
    {
        return $this->hasMany('Modules\Inventory\Models\ItemGroupModifier');
    }

    public function sideItems()
    {
        return $this->hasMany('Modules\Inventory\Models\ItemGroupSideItem');
    }

    public function marketplacaCategory() {
        return $this->belongsTo(MarketplaceCategory::class, 'marketplace_category_id');
    }

    public function scopeVendor($query){
        $query->whereHas('company',function ($q){
            return $q->where('type','vendor');
        });
    }


    public function items()
    {
        return $this->hasMany('Modules\Inventory\Models\ItemGroupItem');
    }


    public function itemsAllCompines()
    {
        return $this->hasMany('Modules\Inventory\Models\ItemGroupItem')->allcompanies();
    }

    /**
     * Get the current balance.
     *
     * @return string
     */
    public function getPictureAttribute($value)
    {
        if (!empty($value) && !$this->hasMedia('picture')) {
            return $value;
        } elseif (!$this->hasMedia('picture')) {
            return false;
        }

        return $this->getMedia('picture')->last();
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
            'url' => route('inventory.item-groups.edit', $this->id),
            'permission' => 'update-inventory-item-groups',
        ];

        $actions[] = [
            'title' => trans('general.duplicate'),
            'icon' => 'file_copy',
            'url' => route('inventory.item-groups.duplicate', $this->id),
            'permission' => 'create-inventory-item-groups',
        ];

        $actions[] = [
            'type' => 'delete',
            'title' => trans_choice('inventory::general.item_groups', 1),
            'icon' => 'delete',
            'route' => 'inventory.item-groups.destroy',
            'permission' => 'delete-inventory-item-groups',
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
        return ItemGroups::new();
    }

    public function scopeSearchArabic($query, $searchTerm)
{
    $lowerCleanSearch = strtolower(trim($searchTerm, ' "\''));
    $likeTerm = '%' . $lowerCleanSearch . '%';

    return $query->where(function ($q) use ($likeTerm) {
        
        $q->where('name', 'LIKE', $likeTerm);
        
        $q->orWhere(function ($jsonGroupQ) use ($likeTerm) {
            
            $jsonGroupQ->whereRaw('JSON_VALID(name) = 1')
                       
                       ->where(function ($jsonSearchQ) use ($likeTerm) {
                           $jsonSearchQ->whereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', [$likeTerm])
                                       ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar\""))) LIKE ?', [$likeTerm]);

                           $jsonSearchQ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', [$likeTerm])
                                       ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en\""))) LIKE ?', [$likeTerm]);
                                       
                           $jsonSearchQ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ko-KR\""))) LIKE ?', [$likeTerm]);
                       });
        });
        
        $q->orWhere('description', 'LIKE', $likeTerm); 
    });
}

}
