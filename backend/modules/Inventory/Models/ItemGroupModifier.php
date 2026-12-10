<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Bkwld\Cloner\Cloneable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ItemGroupModifier extends Model
{
    use HasFactory, Cloneable;

    protected $table = 'inventory_item_group_modifiers';

    protected $fillable = ['company_id', 'item_group_id', 'modifier_id', 'modifier_group_id', 'created_from', 'created_by'];

    public function modifier()
    {
        return $this->belongsTo(Modifier::class);
    }

    public function modifierGroup()
    {
        return $this->belongsTo(ModifierGroup::class);
    }
}
