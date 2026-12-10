<?php

namespace App\Models\Kpi\Setting;

use App\Abstracts\Model;

class Setting extends Model
{
    protected $table = 'operator_settings';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['operator_user_id', 'key', 'value'];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

}
