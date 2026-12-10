<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use App\Traits\Media;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QualityMeasure extends Model
{
    use HasFactory,Media;

    protected $fillable = [
        'code',
        'item_id',
        'batch_id',
        'result',
        'note',
    ];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Inventory\Database\Factories\QualityMeasure::new();
    }

    public function batch(){
        return $this->belongsTo('Modules\Inventory\Models\InventoryItemBatch', 'batch_id', 'id');
    }

    public function item(){
        return $this->belongsTo('App\Models\Common\Item')->withDefault(['name' => trans('general.na')]);
    }
}
