<?php

namespace App\Models\Kpi\Auth;

use Illuminate\Database\Eloquent\Model;

class OperatorPermission extends Model
{
    protected $table = 'operator_permissions';

    protected $fillable = [
        'name',
        'display_name',
        'description'
    ];
}
