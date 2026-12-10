<?php

namespace Modules\Inventory\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemTaxResource extends JsonResource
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
            "id" => $this->tax->id,
            "name" => $this->tax->name,
            "title" => $this->tax->title,
            "rate" => $this->tax->rate,
            "type" => $this->type,
            "enabled" => $this->tax->enabled,
            "company_id" => $this->tax->company_id,
        ];
    }
}
