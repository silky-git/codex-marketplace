<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\Model;

class UserAllowedDevice extends Model
{
    use HasFactory;

    public $fillable = [
        "company_id",
        "user_id",
        "device_id",
        "device_type",
    ];
}
