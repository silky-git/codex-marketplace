<?php

namespace Modules\Pos\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TotalResource extends JsonResource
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
            "company_id" => $this->company_id,
            "type" => $this->type,
            "document_id" => $this->document_id,
            "code" => $this->code,
            "name" => trans($this->name),
            "amount" => $this->amount,
            "title" => trans($this->title),
        ];
    }
}
