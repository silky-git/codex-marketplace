<?php

namespace Modules\Salla\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditingAuditable;
use OwenIt\Auditing\Contracts\Auditable;

class SallaAccounting extends Model implements Auditable
{
    use HasFactory, AuditingAuditable;

    protected $table = 'salla_accounting';

    protected $fillable = ['company_id', 'access_token', 'expire_date_token', 'redirect_url', 'merchant_id', 'refresh_token'];

}
