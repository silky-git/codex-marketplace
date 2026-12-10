<?php

namespace Modules\Inventory\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WarehouseResource extends JsonResource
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
            "id"                    => $this->id,
            "company_id"            => $this->company_id,
            "name"                  => $this->name,
            'name_en'               => $this->getTranslation("name", "en-GB"),
            'name_ar'               => $this->getTranslation("name", "ar-SA"),
            "description"           => $this->description,
            "phone"                 => $this->phone,
            "email"                 => $this->email,
            "country"               => $this->country,
            "city"                  => $this->city,
            "state"                 => $this->state,
            "address"               => $this->address,
            "zip_code"              => $this->zip_code,
            "enabled"               => $this->enabled,

            // "created_from"          => $this->created_from,
            // "created_by"            => $this->created_by,
            // "created_at"            => $this->created_at,
            // "updated_at"            => $this->updated_at,
            // "deleted_at"            => $this->deleted_at,
        ];
    }
}
