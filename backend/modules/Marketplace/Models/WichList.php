<?php

namespace Modules\Marketplace\Models;

use App\Abstracts\Model;
use App\Models\Common\Item;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WichList extends Model
{
    use HasFactory;

    protected $fillable = ['item_id','company_id'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Marketplace\Database\Factories\WichList::new();
    }

    public function item(){
        return $this->belongsTo(Item::class,'item_id');
    }
}
