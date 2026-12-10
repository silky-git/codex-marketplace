<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditingAuditable;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;

class City extends Model implements Auditable
{
    use HasFactory, HasTranslations, AuditingAuditable;

    protected $guarded = [];

    public $translatable = ['name'];

    protected $fillable = ['name', 'latitude', 'longitude', 'status', 'country_id'];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
}
