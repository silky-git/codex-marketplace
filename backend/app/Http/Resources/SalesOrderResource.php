<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SalesOrderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                     => $this->id,
            'type'                   => $this->type,
            'document_number'        => $this->document_number,
            'order_number'           => $this->order_number,
            'status'                 => $this->status,
            'issued_at'              => $this->issued_at ? $this->issued_at->toIso8601String() : null,
            'due_at'                 => $this->due_at ? $this->due_at->toIso8601String() : null,

            'expected_shipment_date' => $this->expected_shipment_date ? $this->expected_shipment_date->toIso8601String() : null,

            'amount'                 => (double) $this->amount,
            'currency_code'          => $this->currency_code,
            'currency_rate'          => (double) $this->currency_rate,

            'category_id'            => $this->category_id,

            'contact_id'             => $this->contact_id,
            'contact_name'           => $this->contact_name,
            'contact_email'          => $this->contact_email,

            'items' => $this->whenLoaded('items', function() {
                return $this->items->map(function($item) {
                    return [
                        'id'          => $item->id,
                        'item_id'     => $item->item_id,
                        'category_id' => $item->category_id,
                        'name'        => $item->name,
                        'quantity'    => (double) $item->quantity,
                        'price'       => (double) $item->price,
                        'total'       => (double) $item->total,
                        'description' => $item->description,
                    ];
                });
            }),

            'totals' => $this->whenLoaded('totals', function() {
                return $this->totals->map(function($total) {
                    return [
                        'code'   => $total->code,
                        'name'   => $total->name,
                        'amount' => (double) $total->amount,
                    ];
                });
            }),

            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : null,
        ];
    }
}
