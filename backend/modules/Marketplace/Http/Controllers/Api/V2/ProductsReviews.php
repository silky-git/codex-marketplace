<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Marketplace\Http\Repositories\ProductsReviewsRepository;
use Modules\Marketplace\Http\Requests\ProductReviewRequest;
use Modules\Marketplace\Http\Resources\ReviewsResource;
use Modules\Marketplace\Http\Traits\GeneralTrait;

class ProductsReviews extends Controller
{
    use GeneralTrait;
    public $repository;
    public function __construct(ProductsReviewsRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index($id)
    {
        $data = $this->repository->find($id);
        if (empty($data)) {
            return $this->errorResponse([],404,'No reviews found');
        }
        return $this->successResponse(new ReviewsResource($data), 200, 'success');
    }



    public function store(ProductReviewRequest $request)
    {
        $check=$this->repository->checkIfUserAlreadyHasReview($request->item_id);
        if ($check == false){
            $this->repository->store($request->all());
            return $this->successResponse([], 200, 'success');
        }
        return $this->errorResponse([],422,trans_choice('marketplace::general.already_have_a_reviews', 1));
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('marketplace::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('marketplace::edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
