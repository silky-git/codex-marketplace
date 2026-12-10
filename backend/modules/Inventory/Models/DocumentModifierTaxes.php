<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Bkwld\Cloner\Cloneable;


class DocumentModifierTaxes extends Model
{
    use Cloneable;

    protected $table = 'document_modifier_taxes';

    protected $appends = ['rate', 'tax_ids'];


    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['company_id', 'document_id', 'tax_id', 'document_modifier_id', 'name', 'amount'];

    public function document_modifier()
    {
        return $this->belongsTo('Modules\Inventory\Models\DocumentModifiers')->withDefault(['name' => trans('general.na')]);
    }

    public function tax()
    {
        return $this->belongsTo('App\Models\Setting\Tax')->withDefault(['name' => trans('general.na'), 'rate' => 0]);
    }

    public function getRateAttribute()
    {
        return $this->tax->rate;
    }

    public function getTaxIdsAttribute($document_modifier_id)
    {
        // this will return all the tax ids of the document modifier
        $tax_ids = DocumentModifierTaxes::where("document_modifier_id", $document_modifier_id)->pluck("tax_id")->toArray();
        return $tax_ids;
    }

}
