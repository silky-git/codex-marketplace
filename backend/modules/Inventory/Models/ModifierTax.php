<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Bkwld\Cloner\Cloneable;


class ModifierTax extends Model
{
    use Cloneable;

    protected $table = 'inventory_modifier_taxes';

    protected $appends = ['tax_name'];


    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['company_id', 'modifier_id', 'tax_id', 'created_from'];

    public function modifier()
    {
        return $this->belongsTo('Modules\Inventory\Models\Modifier')->withDefault(['name' => trans('general.na')]);
    }

    public function tax()
    {
        return $this->belongsTo('App\Models\Setting\Tax')->withDefault(['name' => trans('general.na'), 'rate' => 0]);
    }


    //get attribute for tax name
    public function getTaxNameAttribute()
    {
        return $this->tax->name;
    }
}
