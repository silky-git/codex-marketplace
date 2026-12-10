<?php

namespace Modules\Pos\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Pos\Http\Requests\RestaurantFloorsRequest;
use Modules\Pos\Http\Resources\RestaurantFloorsResource;
use Modules\Pos\Jobs\RestaurantFloorsCreate;
use Modules\Pos\Jobs\RestaurantFloorsDelete;
use Modules\Pos\Jobs\RestaurantFloorsUpdate;
use Modules\Pos\Models\RestaurantFloor;

class RestaurantFloorsController extends ApiController
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
      $floors = RestaurantFloor::collect();
      return $this->respond(RestaurantFloorsResource::collection($floors));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(RestaurantFloorsRequest $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new RestaurantFloorsCreate($request));
        return $this->respond($response);
    }
    
    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($restaurant_floor)
    {
        $floor = RestaurantFloor::find($restaurant_floor);
        return $this->respond(new RestaurantFloorsResource($floor));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(RestaurantFloorsRequest $request, $id):JsonResponse
    {
        $response = $this->ajaxDispatch(new RestaurantFloorsUpdate($id, $request));
        return $this->respond($response);
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destory($id)
    {
        $response = $this->ajaxDispatch(new RestaurantFloorsDelete($id));
        return $this->respond($response);
    }
}
