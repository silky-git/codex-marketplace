<?php

namespace Modules\Pos\Http\Resources;

use DateTime;
use Carbon\Carbon;
use BaconQrCode\Encoder\QrCode;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Pos\Http\Resources\ReceiptDateiledItemResource;
use SimpleSoftwareIO\QrCode\Facades\QrCode as FacadesQrCode;
use Modules\Pos\Http\Resources\ResciptItemMadaCallBackResource;

class CurrentShiftResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $user_name = optional($this->user)->name;
        
        $response = [
            'id'                   =>        $this->id,
            'start_date'           =>        $this->created_at->format('Y-m-d'),
            'start_time'           =>        $this->created_at->format('H:i:s'),
            'user'                 =>        !empty($user_name) ?  $user_name : "N/A",
            'warehouses'           =>        $this->warehouse->name,
            'warehouse_id'         =>        $this->warehouse->id,
            'closing_amount'       =>        round($this->total_close_amount, 2),
            'opening_amount'       =>        collect($this->cashRegisterTransaction()->get()->toArray())->where('type', 'open')->sum('amount'),
        ];

        return $response;
    }
}
