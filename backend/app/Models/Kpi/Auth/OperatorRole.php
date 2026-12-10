<?php

namespace App\Models\Kpi\Auth;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OperatorRole extends Model
{
    use SoftDeletes;
    protected $table = 'operator_roles';

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'created_by',
    ];

    protected $casts = [
        'is_system_role' => 'boolean',
    ];

    public function permissions()
    {
        return $this->belongsToMany(
            OperatorPermission::class,
            'operator_role_permission',
            'operator_role_id',
            'operator_permission_id'
        );
    }

    public function users()
    {
        return $this->hasMany(Operator::class, 'operator_role_id');
    }


    public function isSystem(): bool
    {
        return (bool) $this->is_system_role;
    }

    /**
     * Protect system roles & roles with active users
     */
    protected static function booted()
    {
        static::updating(function ($role) {
            if ($role->isSystem()) {
                abort(403, 'System roles cannot be modified.');
            }
        });

        static::deleting(function ($role) {
            if ($role->isSystem()) {
                abort(403, 'System roles cannot be deleted.');
            }

            // IMPORTANT: block ANY assigned user
            if ($role->users()->exists()) {
                abort(422, 'Role is assigned to users and cannot be deleted.');
            }
        });
    }



}
