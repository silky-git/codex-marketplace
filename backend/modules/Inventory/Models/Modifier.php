<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;

class Modifier extends Model
{
    use HasFactory, HasTranslations;

    protected $table = 'inventory_modifiers';

    protected $fillable = ['company_id', 'name', 'type', 'price', 'enabled', 'quantity', 'limit'];

    protected $appends = ['sale_price_with_tax', 'modifier_tax' , 'tax_ids'];

    protected $translatable = ['name'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Inventory\Database\Factories\Modifier::new();
    }


    public function modifiersGroup()
    {
        return $this->belongsToMany(ModifierGroup::class, 'inventory_modifiers_group_modifiers', 'modifier_id', 'modifiers_group_id');
    }

    public function modifiersModifiers()
    {
        return $this->belongsToMany(ModifierModifiers::class, 'inventory_modifier_modifiers', 'modifier_id', 'modifier_id');
    }

    public function taxes()
    {
        return $this->hasMany('Modules\Inventory\Models\ModifierTax', 'modifier_id', 'id');
    }

    public function getSalePriceWithTaxAttribute()
    {
        $price = $this->price;
        $sale_price_with_tax = $price;

        $taxes = $this->taxes;
        if ($taxes) {
            foreach ($taxes as $tax) {
                $sale_price_with_tax += $price * ($tax->tax->rate / 100);
            }
        }
        return (float) number_format($sale_price_with_tax, 2, '.', '');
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
            'url' => route('inventory.modifiers.edit', $this->id),
            'permission' => 'update-inventory-modifiers',
        ];

        $actions[] = [
            'type' => 'delete',
            'title' => trans_choice('inventory::general.modifiers', 1),
            'icon' => 'delete',
            'route' => 'inventory.modifiers.destroy',
            'permission' => 'delete-inventory-modifiers',
            'model' => $this,
        ];

        return $actions;
    }

    /**
     * Get the taxes.
     */
    public function getModifierTaxAttribute()
    {
        return $this->taxes;

    }

    public function getTaxIdsAttribute()
    {
        return $this->taxes()->pluck('tax_id');
    }

    public function scopeSearchArabic($query, $searchTerm)
    {
        return $query->where(function($q) use ($searchTerm) {
            $q->whereRaw('JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\"")) LIKE ?', ['%' . $searchTerm . '%'])
              ->orWhereRaw('JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\"")) LIKE ?', ['%' . $searchTerm . '%'])
              ->orWhereRaw('JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ko-KR\"")) LIKE ?', ['%' . $searchTerm . '%']);
        });
    }

    protected function getSearchStringAttributes()
    {
        return [
            'name',
        ];
    }
}
