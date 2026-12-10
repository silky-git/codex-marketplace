<?php

namespace Modules\Pos\Http\Resources;

use Modules\Pos\Models\Order;
use Modules\Pos\Models\RestaurantFloor;
use App\Models\Document\DocumentOptions;
use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantAfterTablesCreateResource extends JsonResource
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
            'id'                =>    $this->id,
            'name'              =>    $this->code,
            'customer_name'     =>    $this->name,
            'floor'             =>    new RestaurantFloorsResource($floor),
            'no_of_chair'       =>    $this->no_of_chair,
            'enabled'           =>    $this->enabled,
            "status"            =>    $this->getStatus()

        ];
    }


    private function checkAvaliabilityTable()
    {

        // get order status is pending  and join documentoptions table
        $documents = Order::where('status', 'pending')
        ->join('document_options', 'documents.id', '=', 'document_options.document_id')
        ->where('document_options.key', 'table_number')
        ->where('document_options.value', $this->code)
            ->first();

        return !empty($documents) ? false : true;
    }

    private function getStatus(){
        $reserved_status  =  !empty($this->reservation_date) && !empty($this->reservation_time)? true : false;
        $avaliability     =  $this->checkAvaliabilityTable();

        if ($reserved_status==true){
            $status='reserved';
        }elseif($avaliability== true){
            $status='available';
        }else{
            $status='busy';
        }

        return $status;
    }
}

