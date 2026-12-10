<?php

namespace Modules\Marketplace\Http\Repositories;



use App\Models\Common\Item;
use Illuminate\Support\Facades\Request;
use Modules\Marketplace\Models\Reviews;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ProductsReviewsRepository
{

    public function model(){
        return new Item();
    }


    public function find($id){
        $item = $this->model()->allCompanies()->find($id);
        return $item;
    }

    public function store($request){
        $review = Reviews::updateOrCreate(['customer_id' => auth()->user()->id,
            'reviewable_type' => 'App\Models\Common\Item',
            'reviewable_id' =>$request['item_id']
        ],
            [
            'rate' => $request['rate'],
            'review' =>$request['review'],
        ]);

        return $review;
    }

    public function checkIfUserAlreadyHasReview($item_id){
        $count=\DB::table('reviews')->where('reviewable_type' , 'App\Models\Common\Item')->where('reviewable_id',$item_id)->where('customer_id' , auth()->user()->id)->count();
        if ($count >= 1){
            return true;
        }else{
            return  false;
        }
    }




}
