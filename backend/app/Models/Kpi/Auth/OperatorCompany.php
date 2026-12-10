<?php

namespace App\Models\Kpi\Auth;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Operator;

class OperatorCompany extends Model
{
    use Operator;
    
    protected $table = 'operator_companies';

    protected $tenantable = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['operator_id', 'company_id'];


    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;


    public function operator()
    {
        return $this->belongsTo('App\Models\Kpi\Auth\Operator');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Common\Company');
    }

    public static function getCurrent()
    {
        if (!app()->has(static::class)) {
            return null;
        }

        return app(static::class);
    }
}
