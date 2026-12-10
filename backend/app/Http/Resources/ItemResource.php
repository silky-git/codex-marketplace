<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public function toArray($request)
{
    return [
        'id'                          => $this->id,
        'company_id'                  => $this->company_id,
        'type'                        => $this->type,
        'name'                        => $this->name,
        'name_ar'                     => $this->getTranslation('name', 'ar-SA') ?? $this->getTranslation('name', 'ar'),
        'sku'                         => $this->sku,
        'description'                 => $this->description ?? false,
        'sale_price'                  => $this->sale_price,
        'purchase_price'              => $this->purchase_price,
        'unit'                        => $this->unit,
        'enabled'                     => (bool) $this->enabled,
        'is_raw_material'             => (bool) $this->is_raw_material,
        'created_from'                => $this->created_from,
        'created_by'                  => $this->created_by,
        'created_at'                  => $this->created_at,
        'updated_at'                  => $this->updated_at,
        'deleted_at'                  => $this->deleted_at,
        'marketplace_category_id'     => $this->marketplace_category_id,
        'marketplace_category_name'   => $this->marketplacaCategory?->name ?? null,
        'maximum_quantity'            => $this->maximum_quantity,
        'minimum_quantity'            => $this->minimum_quantity,

        'tariffCode'                  => $this->tariffCode,
        'tariffCodeDescriptionArabic' => $this->tariffCodeDescriptionArabic,
        'customsDuty'                 => $this->customsDuty,

        'item_id'                     => $this->id,
        'tax_ids'                     => $this->tax_ids ?? [],
        'img'                         => $this->img,
        'images'                      => $this->images_urls ?? [],

        'ean_upc_barcode'             => $this->ean_upc_barcode ?? "",
        'inventory_item_sku'          => $this->inventory_item_sku ?? "",

        'sale_price_with_tax'         => $this->sale_price_with_tax,
        'default_warehouse_id'        => $this->default_warehouse_id,
        'tax_percentage'              => $this->tax_percentage,
        'inclusive_tax_percentage'    => $this->inclusive_tax_percentage,

        'category_name'               => $this->category?->name ?? null,
        'category_id'                 => $this->category_id,
        'inventory'                   => $this->inventoryAllCompanies ?? [],
        'pos_barcode'                 => [
            'item_id' => $this->id,
            'code'    => $this->pos_barcode?->code ?? $this->ean_upc_barcode ?? "",
        ],
        'taxes'                       => $this->taxes ?? [],
        'short_description'           => $this->short_description ?? false,
    ];
}
}
