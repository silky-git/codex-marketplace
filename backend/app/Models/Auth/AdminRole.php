<?php

namespace App\Models\Auth;

use App\Abstracts\Model;

class AdminRole extends Model
{
    protected $table = 'admin_roles';

    protected $tenantable = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['admin_id', 'role_id'];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    public function admin()
    {
        return $this->belongsTo('App\Models\Auth\Admin');
    }

    public function role()
    {
        return $this->belongsTo('App\Models\Auth\Role');
    }
}
