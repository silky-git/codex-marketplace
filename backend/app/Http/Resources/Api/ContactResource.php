<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Pos\Models\Order;

class ContactResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $orders = Order::where('contact_id', $this->id)
            ->selectRaw('COUNT(*) as total_orders, SUM(amount) as total_orders_amount')
            ->first();

        $data = [
            "id"                    => $this->id,
            "company_id"            => $this->company_id,
            "type"                  => $this->type,
            "name"                  => $this->name,
            'name_en'               => $this->getTranslation("name", "en-GB"),
            'name_ar'               => $this->getTranslation("name", "ar-SA"),
            "email"                 => $this->email,
            "user_id"               => $this->user_id,
            "tax_number"            => $this->tax_number,
            "phone"                 => $this->phone,
            "address"               => $this->address,
            "city"                  => $this->city,
            "zip_code"              => $this->zip_code,
            "state"                 => $this->state,
            "country"               => $this->country,
            "website"               => $this->website,
            "currency_code"         => $this->currency_code,
            "enabled"               => $this->enabled,
            "reference"             => $this->reference,
            "customer_company_id"   => $this->customer_company_id,
            "customer_group_id"     => $this->customer_group_id,
            "location"              => $this->location,
            'total_orders'          => $orders->total_orders,
            'total_orders_amount'   => round($orders->total_orders_amount, 2),
            "car_brand"             => $this->car_brand,
            "car_plate_number"      => $this->car_plate_number,
            "number_of_persons"     => $this->number_of_persons,
            "car_plate_img_url"     => $this->car_plate_img_url,
            
            // "permissions"           => $this->permissions, 

            // "created_from"          => $this->created_from,
            // "created_by"            => $this->created_by,
            // "created_at"            => $this->created_at,
            // "updated_at"            => $this->updated_at,
            // "deleted_at"            => $this->deleted_at,
        ];

        return $data;
    }
}
