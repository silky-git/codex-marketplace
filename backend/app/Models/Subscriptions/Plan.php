<?php

namespace App\Models\Subscriptions;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use SoftDeletes;
    protected $table = 'plans';
    protected $guarded = [];

}
