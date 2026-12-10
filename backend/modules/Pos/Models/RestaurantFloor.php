<?php

namespace Modules\Pos\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RestaurantFloor extends Model
{
    use HasFactory;

    protected $fillable = ['name','code','company_id'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Pos\Database\Factories\RestaurantFloor::new();
    }
}
