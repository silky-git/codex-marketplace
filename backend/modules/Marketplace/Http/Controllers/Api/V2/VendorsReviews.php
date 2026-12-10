<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Marketplace\Http\Repositories\ProductsReviewsRepository;
use Modules\Marketplace\Http\Repositories\VendorReviewsRepository;
use Modules\Marketplace\Http\Requests\VendorsReviewRequest;
use Modules\Marketplace\Http\Resources\ReviewsResource;
use Modules\Marketplace\Http\Resources\ReviewsVendorsResource;
use Modules\Marketplace\Http\Traits\GeneralTrait;

class VendorsReviews extends Controller
{
    use GeneralTrait;
    public $repository;
    public function __construct(VendorReviewsRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index($id)
    {
        $data=$this->repository->find($id);
        return $this->successResponse(new ReviewsVendorsResource($data),200,'success');
    }



    public function store(VendorsReviewRequest $request)
    {
        $check=$this->repository->checkIfUserAlreadyHasReview($request->vendor_id);
        if ($check == false) {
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
