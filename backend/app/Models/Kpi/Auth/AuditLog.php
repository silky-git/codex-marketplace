<?php

namespace App\Models\Kpi\Auth;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'actor_type',
        'actor_id',
        'action',
        'entity_type',
        'entity_id',
        'changes',
    ];

    protected $casts = [
        'changes' => 'array',
    ];
}
