<?php

namespace Modules\Pos\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExhibitionsIntegration extends Model
{
    use HasFactory;

    protected $table = 'exhibitions_integration';

    protected $fillable = [
        'log_datetime',
        'company_id',
        'user_id',
        'payload',
        'declaration_number',
    ];

    //appends
    protected $appends = [
        'log_datetime',
    ];


    //datetime
    public function getLogDatetimeAttribute($value)
    {
        return $this->attributes['log_datetime'] = $value ? date('Y-m-d H:i:s', strtotime($value)) : null;
    }

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Pos\Database\Factories\ExhibitionsIntegration::new();
    }
}
