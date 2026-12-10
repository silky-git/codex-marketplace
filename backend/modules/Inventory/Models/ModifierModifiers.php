<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ModifierModifiers extends Model
{
    use HasFactory;

    protected $table = 'inventory_modifier_modifiers';

    protected $tenantable = false;

    protected $fillable = ['modifier_group_id', 'modifier_id'];

    public $appends = ['all_modifiers'];

    public $timestamps = false;

    protected $forceDeleting = true;

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Inventory\Database\Factories\ModifierModifiers::new();
    }

    /**
     * Disable soft deletes for this model
     */
    public static function bootSoftDeletes() {}

    
    public function modifiers(){

        return $this->belongsTo(Modifier::class, 'modifier_id');
        
    }

    public function modifierGroup(){

        return $this->belongsTo(ModifierGroup::class, 'modifier_group_id');

    }


    public function getAllModifiers(){
        $modifiers = [];
        $modifier = $this->modifiers;

        foreach ($modifier as $mod) {
            $modifiers[] = $mod->modifiers;
        }

        $modifiers = collect($modifiers)->flatten();

        return $modifiers;
    }
}
