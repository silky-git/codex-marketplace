<?php

namespace Modules\Pos\Models;

use App\Abstracts\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RestaurantTable extends Model
{
    use HasFactory;

    protected $fillable = ['company_id', 'floor_id', 'customer_name', 'code', 'no_of_chair', 'enabled', 'reservation_date', 'reservation_time', 'status', 'customer_phone'];


    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Pos\Database\Factories\RestaurantTable::new();
    }

    public function floor()
    {
        $this->belongsTo(RestaurantFloor::class, 'floor_id');
    }

    public function reservations()
    {
        return $this->hasMany(RestaurantTableReservation::class, 'table_id');
    }

    public function getStatusAttribute()
    {
        $hasOrders = Order::where('status', 'pending')
            ->join('document_options', 'documents.id', '=', 'document_options.document_id')
            ->where('document_options.key', 'table_number')
            ->where('document_options.value', $this->code)
            ->first();

        $reserved_status  =  !empty($this->reservation_date) && !empty($this->reservation_time) ? true : false;

        if ($reserved_status == true) {
            $status = 'reserved';
        } elseif ($hasOrders == false) {
            $status = 'available';
        } else {
            $status = 'busy';
        }

        return $status;
    }
}
