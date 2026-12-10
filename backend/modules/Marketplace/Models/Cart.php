<?php

namespace Modules\Marketplace\Models;

use App\Models\Common\Item;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditingAuditable;
use OwenIt\Auditing\Contracts\Auditable;

class Cart extends Model implements Auditable
{
    use HasFactory, AuditingAuditable;

    protected $guarded = ['id'];

    //relations
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
