<?php

namespace Modules\Pos\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DocumentModifiersResource extends JsonResource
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
            'id'                    =>       $this->id,
            'modifier_id'           =>       $this->modifier_id,
            'document_item_id'      =>       $this->document_item_id,
            'document_id'           =>       $this->document_id,
            'name'                  =>       $this->name,
            'type'                  =>       $this->type,
            'price'                 =>       $this->price,
            'quantity'              =>       $this->quantity,
            'tax'                   =>       $this->tax,
            'discount'              =>       $this->discount,
            'total'                 =>       $this->total,
            'taxes'                 =>       $this->modifier_taxes,
        ];
    }
}
