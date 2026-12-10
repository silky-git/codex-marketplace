<?php

namespace Modules\Pos\Http\Resources;

use App\Models\Common\Item;
use Modules\Inventory\Models\DocumentItem;
use Modules\Inventory\Models\DocumentModifiers;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Pos\Http\Resources\DocumentModifiersResource;
use Modules\Inventory\Models\DocumentModifierTaxes;

class OrderReturnItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $item = Item::with('taxes')->find($this->item_id);
        $warehouse_id = DocumentItem::where("document_id", $this->document_id)->where("item_id", $this->item_id)->where("type", "pos-order")->first();
        $document_modifier = DocumentModifiers::where("document_item_id", $warehouse_id->document_item_id)->get();
        $document_modifier_ids = DocumentModifiers::where("document_item_id", $warehouse_id->document_item_id)->pluck("id")->toArray();

        $tax_ids = $this->tax_ids;
        $modifier_tax_ids = DocumentModifierTaxes::whereIn("document_modifier_id", $document_modifier_ids)->pluck("tax_id")->toArray();
        // here we are going to remove the tax ids which are already in the tax_ids array but only once and no more
        foreach($modifier_tax_ids as $modifier_tax_id){
            if(in_array($modifier_tax_id, $tax_ids)){
                $key = array_search($modifier_tax_id, $tax_ids);
                unset($tax_ids[$key]);
            }
        }
        return [
            'id'                =>      $this->id,
            'company_id'        =>      $this->company_id,
            'type'              =>      $this->type,
            'document_id'       =>      $this->document_id,
            'item_id'           =>      $this->item_id,
            'name'              =>      $this->name,
            'description'       =>      $this->description,
            'sku'               =>      $this->sku,
            'barcode'           =>      $item->inventory()->first()->barcode ?? "",
            'stock_level' =>            $item->inventory()->sum('opening_stock') ?? 0,
            'quantity'          =>      $this->quantity,
            'returned_qty'      =>      $this->returned_qty,
            'price'             =>      $this->price,
            'sale_price_with_tax'=>     $item->sale_price_with_tax,
            'tax'               =>      $this->tax,
            'discount_type'     =>      $this->discount_type,
            'discount_rate'     =>      $this->discount_rate,
            'total'             =>      $this->total,
            'created_from'      =>      $this->created_from,
            'created_by'        =>      $this->created_by,
            'created_at'        =>      $this->created_at,
            'updated_at'        =>      $this->updated_at,
            'deleted_at'        =>      $this->deleted_at,
            'tax_ids'           =>      $tax_ids,
            'discount'          =>      $this->discount,
            'inclusive_tax_percentage' => $this->inclusive_tax_percentage,
            // 'taxes'             =>      $this->taxes,
            'taxes'             =>      $item->taxes,
            'img'             =>      $item->img,
            "warehouse_id"      =>      $warehouse_id->id ?? 0,
            'returnable'        =>      $item->inventory()->sum("returnable") ?? 0,
            "item_modifiers_ids"=>      DocumentModifiersResource::collection($document_modifier),

        ];
    }
}
