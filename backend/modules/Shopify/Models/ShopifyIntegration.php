<?php

namespace Modules\Shopify\Models;

use App\Abstracts\Model;

class ShopifyIntegration extends Model
{
    protected $table = 'shopify_integrations';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['company_id', 'type', 'type_id', 'shopify_id'];

    public function order()
    {
        return $this->belongsTo('App\Models\Document\Document', 'type_id', 'id');
    }

    public function transaction()
    {
        return $this->belongsTo('App\Models\Banking\Transaction', 'type_id', 'document_id');
    }
}
