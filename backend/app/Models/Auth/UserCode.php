<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditingAuditable;
use OwenIt\Auditing\Contracts\Auditable;

class UserCode extends Model implements Auditable
{
    use HasFactory, AuditingAuditable;
    protected $fillable = [
        'user_id',
        'code',
    ];
}
