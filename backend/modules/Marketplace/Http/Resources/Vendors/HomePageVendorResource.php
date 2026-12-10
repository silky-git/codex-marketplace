<?php

namespace Modules\Marketplace\Http\Resources\Vendors;

use App\Models\Setting\Setting;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Common\Media;

class HomePageVendorResource extends JsonResource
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
            'id'                    =>          $this->id,
            'image'                 =>          $this->getImage($this->id),
            'name'                  =>          $this->name  ?? 'my company',
            'minimum_order_price'   =>          $this->getMinimumOrderPrice($this->id),
            'city'                  =>          $this->getCityName($this->city_id),
            'industrial_city'       =>          $this->getIndustrialCity($this->id),
            'company_category'      =>          $this->company_category,
            'is_featured'           =>          $this->is_featured,
        ];
    }

    public function getCityName($city_id)
    {
        $city = \DB::table('cities')->where('id', $city_id)->first();
        return $city ? $city->name : null;
    }

    public function getIndustrialCity($id)
    {
        $setting = Setting::withoutGlobalScope('App\Scopes\Company')
            ->where('company_id', $id)
            ->where('key', 'company.industrial_city')
            ->first();

        return $setting ? $setting->value : null;
    }

    public function getImage($id)
    {
        $mediable = \DB::table('mediables')->where('mediable_id', $id)->where('tag', 'company.logo')->orderBy('media_id','desc')->first();

        $picture = Media::withoutGlobalScope('App\Scopes\Company')->find($mediable->media_id ?? 0);

        if (!empty($picture)) {
            return route("image.get", ["path" => $picture->getDiskPath()]);
        } else {
            return url('/public/img/company.png');
        }
    }

    public function getMinimumOrderPrice($id)
    {
        $settings = Setting::withoutGlobalScope('App\Scopes\Company')->where('company_id', $id)->where('key', 'company.minimum_order_amount')->first();
        if ($settings) {
            return $settings->value ?? null;
        } else {
            return  null;
        }
    }
}
