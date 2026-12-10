<?php

namespace Modules\Marketplace\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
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
            "id" => $this->id,
            "type" => $this->type,
            "address" => $this->address,
            "city_name" => $this->city_name,
            "country_name" => $this->country_name,
            "zip_code" => $this->zip_code,
            "state" => $this->state,
            "phone" => $this->phone,
            "default" => $this->defult,
        ];
    }
}
