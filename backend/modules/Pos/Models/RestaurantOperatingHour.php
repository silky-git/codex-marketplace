<?php

namespace Modules\Pos\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RestaurantOperatingHour extends Model
{
    protected $fillable = ['company_id', 'day', 'start_time', 'end_time'];

    public static function getHoursForDay($day)
    {
        return self::where('day', $day)->first();
    }
}
