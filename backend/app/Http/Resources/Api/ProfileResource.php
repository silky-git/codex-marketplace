<?php

namespace App\Http\Resources\Api;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Pos\Http\Resources\CurrentShiftResource;
use Modules\Pos\Models\CashRegister;

class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $company = company();
        $currentShift = CashRegister::getCurrentShift();

        $data = [
            "id" => $this->id,
            "name" => $this->name,
            "username" => $this->username,
            "email" => $this->email,
            "last_logged_in_at" => company_date($this->last_logged_in_at),
            "locale" => $this->locale,
            "enabled" => $this->enabled,
            "created_at" => company_date($this->created_at),
            "phone" => $this->phone,
            "image_url" => $this->image_url,
            "role" => $this->roles->first()->only(["id", "display_name"]),
            "company" => [
                "id" => $company->id,
                "name" => $company->name,
                "domain" => $company->domain,
                "enabled" => $company->enabled,
                "city_id" => $company->city_id,
                "created_by" => $company->created_by,
                "created_at" => company_date($company->created_at),
                "type" => $company->type,
                "tax_number" => $company->tax_number,
                "cr_number" => (string) setting('vendor.cr_number', '', $company->id),
                "image_url" => $company->image_url,
            ],
            'session' => $currentShift ? new CurrentShiftResource($currentShift) : [],
        ];


        return $data;
    }
}
