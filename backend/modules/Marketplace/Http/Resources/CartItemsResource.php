<?php

namespace Modules\Marketplace\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CartItemsResource extends JsonResource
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
            "quantity" => $this->quantity,
            "price" => $this->quantity * $this->item->sale_price,
            "id" => $this->item->id,
            'name' => $this->item->name,
            'picture'               =>                   $this->getImg($this->id),
            'tax_data'              =>                   $this->mtaxesData,
            'vendor_name' => $this->item->company->name ?? '',
        ];
    }
    public function getImg($id){
        $mediable=\DB::table('mediables')->where('mediable_id',$id)->where('tag','picture')->first();
      //  dd($mediable);
        $picture = \App\Models\Common\Media::withoutGlobalScope(Company::class)->find($mediable->media_id);
      
        if (!empty($picture)) {
            return route("image.get", ["path" => $picture->getDiskPath()]);
        } else {
            return url('/modules/Pos/Resources/assets/img/item-placeholder.png');
        }
    }
}
