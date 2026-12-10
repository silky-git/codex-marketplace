<?php

namespace Modules\Marketplace\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductAlternative extends Model
{
    use HasFactory;

    protected $fillable = ['company_id','item_id','alternative_id'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Marketplace\Database\Factories\ProductAlternative::new();
    }
}
