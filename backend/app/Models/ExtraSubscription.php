<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Abstracts\Model;

class ExtraSubscription extends Model
{
    use HasFactory;

    public $fillable = [
        "subscription_id",
        "company_id",
        "features",
        "enabled",
    ];
}
