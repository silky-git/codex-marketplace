<?php

namespace App\Models\Plugins;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItbaVisitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',    // Reference to the related document
        'first_name',     // Visitor's first name
        'last_name',      // Visitor's last name
        'id_type',        // Type of ID (e.g., GCC_ID, passport)
        'id_number',      // ID number
        'nationality',    // Nationality of the visitor
    ];
}
