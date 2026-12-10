<?php

namespace Modules\Pos\Http\Resources;

use Modules\Pos\Models\Order;
use Modules\Pos\Models\RestaurantFloor;
use App\Models\Document\DocumentOptions;
use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantTablesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $floor=RestaurantFloor::find($this->floor_id);
        return [
            'id'                          =>    $this->id,
            'name'                        =>    $this->code,
            'customer_name'               =>    $this->customer_name,
            'floor_id'                    =>    $this->floor_id,
            'no_of_chair'                 =>    $this->no_of_chair,
            "status"                      =>    $this->status,
            "reservation_date"            =>    $this->reservation_date,
            "reservation_time"            =>    $this->reservation_time,
            'customer_phone'              =>    $this->customer_phone
        ];
    }


    // Moved To Model attributes So it Can be used globaly for now

    // private function checkAvaliabilityTable()
    // {

    //     // get order status is pending  and join documentoptions table
    //     $documents = Order::where('status', 'pending')
    //     ->join('document_options', 'documents.id', '=', 'document_options.document_id')
    //     ->where('document_options.key', 'table_number')
    //     ->where('document_options.value', $this->code)
    //         ->first();

    //     return !empty($documents) ? false : true;
    // }

    // private function getStatus(){
    //     $reserved_status  =  !empty($this->reservation_date) && !empty($this->reservation_time)? true : false;
    //     $avaliability     =  $this->checkAvaliabilityTable();

    //     if ($reserved_status==true){
    //         $status='reserved';
    //     }elseif($avaliability== true){
    //         $status='available';
    //     }else{
    //         $status='busy';
    //     }

    //     return $status;
    // }
}

