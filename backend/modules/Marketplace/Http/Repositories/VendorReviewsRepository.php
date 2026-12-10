<?php

namespace Modules\Marketplace\Http\Repositories;



use App\Models\Common\Company;
use App\Models\Common\Item;
use Illuminate\Support\Facades\Request;
use Modules\Marketplace\Models\Reviews;

class VendorReviewsRepository
{

    public function model(){
        return new Company();
    }


    public function find($id){
        $item = $this->model()->allCompanies()->find($id);
        return $item;
    }

    public function store($request){
        $review = Reviews::updateOrCreate(['customer_id' => auth()->user()->id,
            'reviewable_type' => 'App\Models\Common\Company',
            'reviewable_id' =>  $request['vendor_id']],[
            'rate' => $request['rate'],
            'review' =>$request['review'],
        ]);

        return $review;
    }

    public function checkIfUserAlreadyHasReview($vendor_id){
        $count=\DB::table('reviews')->where('reviewable_type' , 'App\Models\Common\Company')->where('reviewable_id',$vendor_id)->where('customer_id' , auth()->user()->id)->count();
        if ($count >= 1){
            return  true;
        }else{
            return  false;
        }
    }

}
