<?php

namespace App\Models\Common;

use App\Traits\Owners;
use App\Traits\Sources;
use App\Traits\Tenants;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditingAuditable;
use OwenIt\Auditing\Contracts\Auditable;
use Plank\Mediable\Media as BaseMedia;

class Media extends BaseMedia implements Auditable
{
    use Owners, SoftDeletes, Sources, Tenants, AuditingAuditable;

    protected $dates = ['deleted_at'];

    protected $fillable = ['company_id', 'created_from', 'created_by'];


}
