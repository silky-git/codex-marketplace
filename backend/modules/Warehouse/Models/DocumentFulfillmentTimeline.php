<?php

namespace Modules\Warehouse\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentFulfillmentTimeline extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_fulfillment_id',
        'type',
    ];

     /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'created' => 'datetime:Y-m-d H:m:s',
    ];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        // return \Modules\Warehouse\Database\Factories\DocumentFulfillmentTimeline::new();
    }
}
