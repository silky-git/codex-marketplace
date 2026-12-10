<?php

namespace Modules\Pos\Http\Resources;

use Modules\Pos\Models\Order;
use Modules\Pos\Models\RestaurantFloor;
use App\Models\Document\DocumentOptions;
use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantTablesReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'                          =>    $this->id,
            'table_id'                    =>    $this->table_id,
            'table_number'                =>    $this->table?->code,
            'no_of_chair'                 =>    $this->table?->no_of_chair,
            'customer_name'               =>    $this->customer_name,
            'start_time'                  =>    $this->start_time,
            'end_time'                    =>    $this->end_time,
            "customer_phone"              =>    $this->customer_phone,
            "estimated_waiting_time"      =>    $this->estimated_waiting_time,
            "status"                      =>    $this->status,
        ];
    }
}
