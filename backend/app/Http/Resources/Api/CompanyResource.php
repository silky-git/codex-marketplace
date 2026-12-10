<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id'                        =>          $this->id,
            'domain'                    =>          $this->domain,
            'enabled'                   =>          $this->enabled,
            'city_id'                   =>          $this->city_id,
            'type'                      =>          $this->type,
            'address'                   =>          $this->address,
            'city'                      =>          $this->city,
            'country'                   =>          $this->country,
            'email'                     =>          $this->email,
            'name'                      =>          $this->name,
            'phone'                     =>          $this->phone,
            'state'                     =>          $this->state,
            'tax_number'                =>          $this->tax_number,
            'zip_code'                  =>          $this->zip_code,
            'account'                   =>          $this->account,
            'currency_code'             =>          $this->currency_code,
            'currency_rate'             =>          $this->currency_rate,
            'expense_category'          =>          $this->expense_category,
            'income_category'           =>          $this->income_category,
            'locale'                    =>          $this->locale,
            'location'                  =>          $this->location,
            'image_url'                 =>          $this->image_url,
            'image_base64'              =>          $this->image_base64,         
        ];
    }
}
