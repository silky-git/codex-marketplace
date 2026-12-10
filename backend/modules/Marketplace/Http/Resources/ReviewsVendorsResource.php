<?php

namespace Modules\Marketplace\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReviewsVendorsResource extends JsonResource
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
                'total_rate'         =>  $this->getReviewsCount(),
                'rate_statistics'    =>  [

                    'rate-1-percentage'=>$this->getSpecificRatePercentage(1),
                    'rate-2-percentage'=>$this->getSpecificRatePercentage(2),
                    'rate-3-percentage'=>$this->getSpecificRatePercentage(3),
                    'rate-4-percentage'=>$this->getSpecificRatePercentage(4),
                    'rate-5-percentage'=>$this->getSpecificRatePercentage(5)

                ],
                'reviews'   =>  ReviewsItemResource::collection($this->getReviews())
        ];
    }

    public function getReviews(){
        return $reviews=\DB::table('reviews')->where('reviewable_type','App\Models\Common\Company')->where('reviewable_id',$this->id)->get();
    }

    public function getReviewsCount(){
        return $reviews=\DB::table('reviews')->where('reviewable_type','App\Models\Common\Company')->where('reviewable_id',$this->id)->count();
    }

    public function getSpecificRatePercentage($number){
        $reviews=\DB::table('reviews')->where('reviewable_type','App\Models\Common\Company')->where('reviewable_id',$this->id)->where('rate',$number)->count();
        $all_reviews=$this->getReviewsCount();
        if ($all_reviews!=0){
            $percentage=($reviews/$all_reviews) * 100;
            return round($percentage,2);
        }else{
            return 0;
        }
    }
}
