<?php

namespace Modules\Pos\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptDateiledItemResource extends JsonResource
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
            'item_name'                 => $this->name,
            'total_total'               => $this->total,
            //'currency_code'       =>$this->currency_code,
            'item_quantity'             =>  $this->quantity,
            'item_discount_rate'        => $this->discount_rate,
            'translated_names'         => $this->getItemTranslatedNames(),
        ];
    }

    protected function getItemTranslatedNames()
    {
        if (method_exists($this->item, 'getTranslations')) {
            return $this->item->getFormattedTranslations('name') ?? [$this->name];
        }

        return [user()->locale => $this->name];
    }
}
