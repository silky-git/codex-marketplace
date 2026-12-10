<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WarehouseResource extends JsonResource
{
    public function toArray($request)
{
    return [
        'id'                 => $this->id,
        'name'               => $this->name,
        'name_en'            => $this->getTranslation('name', 'en-GB'),
        'name_ar'            => $this->getTranslation('name', 'ar-SA'),
        'email'              => $this->email,
        'phone'              => $this->phone,
        'address'            => $this->address,
        'city'               => $this->city,
        'state'              => $this->state,
        'zip_code'           => $this->zip_code,
        'country'            => $this->country,
        'latitude'           => (string) $this->latitude,
        'longitude'          => (string) $this->longitude,
        'default_warehouse'  => (bool) $this->default_warehouse,
        'spoilage_warehouse' => (bool) $this->spoilage_warehouse,
        'enabled'            => (bool) $this->enabled,
        'is_default'         => $this->id == setting('inventory.default_warehouse'),

        'users' => $this->whenLoaded('users', function() {
            return $this->users->map(function($user) {
                return [
                    'id'   => $user->id,
                    'name' => $user->name,
                ];
            });
        }),

        'parent_warehouse'   => $this->whenLoaded('parentWarehouse', function() {
            return [
                'id'   => $this->parentWarehouse->id,
                'name' => $this->parentWarehouse->name,
            ];
        }),
        'sub_warehouses'     => WarehouseResource::collection($this->whenLoaded('sub_warehouses')),
        'created_at'         => $this->created_at ? $this->created_at->toIso8601String() : null,
        'updated_at'         => $this->updated_at ? $this->updated_at->toIso8601String() : null,
    ];
}
}
