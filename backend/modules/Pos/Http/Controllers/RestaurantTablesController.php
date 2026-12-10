<?php

namespace Modules\Pos\Http\Controllers;

use App\Abstracts\Http\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Pos\Http\Requests\RestaurantTablesRequest;
use Modules\Pos\Http\Requests\RestaurantTablesUpdateRequest;
use Modules\Pos\Http\Resources\RestaurantTablesResource;
use Modules\Pos\Jobs\RestaurantFloorsCreate;
use Modules\Pos\Jobs\RestaurantFloorsUpdate;
use Modules\Pos\Jobs\RestaurantTablesCreate;
use Modules\Pos\Jobs\RestaurantTablesDelete;
use Modules\Pos\Jobs\RestaurantTablesUpdate;
use Modules\Pos\Models\RestaurantTable;

class RestaurantTablesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $floors = RestaurantTable::when($request->floor_id,function ($q) use ($request){
            return $q->where('floor_id',$request->floor_id);
        })->collect();

        return response([
            'success' => true,
            'tables'  =>  RestaurantTablesResource::collection($floors)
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
    public function store(RestaurantTablesRequest $request):JsonResponse
    {
        $response = $this->ajaxDispatch(new RestaurantTablesCreate($request));
        if ($response['success']){
            $table=RestaurantTable::find($response['data']['id']);
            return response()->json(new RestaurantTablesResource($table));
        }else{
            return response()->json([
                'success' => false,
                 'data'   => []
            ],500);
        }
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($restaurant_table)
    {
        $floor = RestaurantTable::where('floor_id',$restaurant_table)->collect();
        return response([
            'success' => true,
            'tables'  =>  RestaurantTablesResource::collection($floor)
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
    public function update(RestaurantTablesUpdateRequest $request, $restaurant_table):JsonResponse
    {
        $table=RestaurantTable::find($restaurant_table);

        if(!$table){
            return response()->json([
                'success' => false,
                'data'   => [],
                'message' => 'Table not found.'
            ],404);
        }

        $response = $this->ajaxDispatch(new RestaurantTablesUpdate($table, $request));
        if ($response['success']){
            return response()->json(new RestaurantTablesResource($table));
        }else{
            return response()->json([
                'success' => false,
                'data'   => []
            ],500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $response = $this->ajaxDispatch(new RestaurantTablesDelete($id));
        return response()->json($response);
    }
}
