<?php

namespace App\Models\Subscriptions;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function plan()
    {
        return $this->hasOne(Plan::class,'id','plan_id');
    }
    public function company()
    {
        return $this->hasOne('App\Models\Common\Company','id','company_id');
    }

}
