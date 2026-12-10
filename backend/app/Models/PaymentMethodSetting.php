<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentMethodSetting extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'payment_method_settings';

    protected $fillable = [
        'payment_method_id',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array', // JSON → array
    ];

    /**
     * Belongs to payment method
     */
    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }
}