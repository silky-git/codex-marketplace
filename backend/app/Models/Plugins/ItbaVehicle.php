<?php

namespace App\Models\Plugins;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItbaVehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',    // Reference to the related document
        'model',          // Vehicle model (e.g., Corolla)
        'make',           // Vehicle make (e.g., Toyota)
        'registration',   // Registration information
        'plate_number',   // License plate number
    ];
}
