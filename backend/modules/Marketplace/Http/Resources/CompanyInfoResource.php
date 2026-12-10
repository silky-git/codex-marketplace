<?php

namespace Modules\Marketplace\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CompanyInfoResource extends JsonResource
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
            'id'                               =>          $this->id,
            'name'                             =>          $this->name,
            'email'                            =>          $this->email,
            'phone'                            =>          $this->phone ?? '',
            'tax_number'                       =>          $this->tax_number ?? '',
            'commercial_registration_number'   =>          "",
        ];
    }
}
