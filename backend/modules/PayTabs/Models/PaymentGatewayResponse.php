<?php

namespace Modules\PayTabs\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaymentGatewayResponse extends Model
{
    use HasFactory;

    protected $fillable = ["tran_ref","merchant_id","cart_id","tran_date","response","document_number","company_id"];


    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\PayTabs\Database\Factories\PaymentGatewayResponse::new();
    }
}
