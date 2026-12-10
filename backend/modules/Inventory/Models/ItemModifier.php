<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ItemModifier extends Model
{
    use HasFactory;

    protected $table = 'inventory_item_modifiers';

    protected $fillable = ['item_id', 'company_id', 'modifier_id', 'modifier_group_id','type','composite_item_id'];
    
    protected $guarded = [];

    protected $forceDeleting = true;

    /**
     * Disable soft deletes for this model
     */
    public static function bootSoftDeletes() {}

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Inventory\Database\Factories\ItemModifier::new();
    }
    
    public function modifier()
    {
        return $this->belongsTo('Modules\Inventory\Models\Modifier');
    }

    public function modifierGroup()
    {
        return $this->belongsTo('Modules\Inventory\Models\ModifierGroup');
    }

    public function item()
    {
        return $this->belongsTo('App\Models\Common');
    }

}
