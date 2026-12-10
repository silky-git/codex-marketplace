<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class PaymentMethod extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected $table = 'payment_methods';

    protected array $translatable = ['name', 'description', 'note'];

    protected $fillable = [
        'code',     // hyperpay, bank_transfer, cod
        'name',
        'enabled',
        'description',
        'note',
    ];

    protected $casts = [
        'name'    => 'array',
        'description' => 'array',
        'note' => 'array',
        'enabled' => 'boolean',
    ];

    /**
     * One-to-one settings
     */
    public function settings()
    {
        return $this->hasOne(PaymentMethodSetting::class);
    }
}