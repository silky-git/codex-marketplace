<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnersApiToken extends Model
{
    use HasFactory;

    protected $table = 'partners_api_tokens';

    protected $fillable = [
        'name',
        'token_hash',
        'token_plain',
        'scopes',
        'enabled',
        'expires_at',
        'last_used_at',
        'created_by',
    ];

    protected $hidden = ["token_hash"];

    protected $casts = [
        'scopes' => 'array',
        'enabled' => 'boolean',
        'expires_at' => 'datetime',
        'last_used_at' => 'datetime',
    ];
}
