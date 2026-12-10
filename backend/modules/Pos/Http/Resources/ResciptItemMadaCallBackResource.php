<?php

namespace Modules\Pos\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ResciptItemMadaCallBackResource extends JsonResource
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
            'callback_data'  =>$this->mada_callback,
            'payment_method'  =>$this->payment_method
        ];
    }
}
