<?php

namespace Modules\Pos\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Jobs\Common\UpdateContact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Pos\Http\Requests\RestaurantFloorsRequest;
use Modules\Pos\Http\Resources\RestaurantFloorsResource;
use Modules\Pos\Jobs\RestaurantFloorsCreate;
use Modules\Pos\Jobs\RestaurantFloorsDelete;
use Modules\Pos\Jobs\RestaurantFloorsUpdate;
use Modules\Pos\Models\RestaurantFloor;

class RestaurantFloorsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
      $floors = RestaurantFloor::collect();
      return response([
          'success' => true,
          'floors'  =>  RestaurantFloorsResource::collection($floors)
      ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('pos::create');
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
        return response()->json($response);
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
        return response([
            'success' => true,
            'floor'  =>  new RestaurantFloorsResource($floor)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('pos::edit');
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
        return response()->json($response);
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
        return response()->json($response);
    }
}
