<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditingAuditable;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;

class Country extends Model implements Auditable
{
    use HasFactory, HasTranslations, AuditingAuditable;

    protected $guarded=[];

    public $translatable = ['name'];

    protected $fillable = ['name', 'short_name', 'status'];

    public function cities(){
        return $this->hasMany(City::class,'country_id');
    }
}
