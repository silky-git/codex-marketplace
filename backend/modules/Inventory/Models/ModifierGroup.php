<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Bkwld\Cloner\Cloneable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;

class ModifierGroup extends Model
{
    use Cloneable, HasFactory, HasTranslations;

    protected $table = 'inventory_modifiers_group';

    protected $fillable = ['name', 'company_id', 'enabled', 'min', 'max'];

    protected $translatable = ['name'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Inventory\Database\Factories\ModifierGroup::new();
    }

    /**
     * Get the modifiers of the group.
     */
    public function modifiers()
    {
        return $this->hasMany(ModifierModifiers::class);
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
            'url' => route('inventory.modifiers-group.edit', $this->id),
            'permission' => 'update-inventory-modifiers',
        ];

        $actions[] = [
            'type' => 'delete',
            'title' => trans_choice('inventory::general.modifiers', 1),
            'icon' => 'delete',
            'route' => 'inventory.modifiers-group.destroy',
            'permission' => 'delete-inventory-modifiers',
            'model' => $this,
        ];

        return $actions;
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
