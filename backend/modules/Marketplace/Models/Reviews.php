<?php

namespace Modules\Marketplace\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reviews extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Marketplace\Database\Factories\Reviews::new();
    }

    public function reviewable(){
        return $this->morphTo();
    }
}
