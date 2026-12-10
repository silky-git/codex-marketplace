<?php

namespace Modules\Pos\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use App\Enums\DayOfWeek;
use DateTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Pos\Http\Requests\RestaurantTablesCreateReservationRequest;
use Modules\Pos\Http\Requests\RestaurantTablesRequest;
use Modules\Pos\Http\Requests\RestaurantTablesTimeSlotsRequest;
use Modules\Pos\Http\Requests\RestaurantTablesUpdateRequest;
use Modules\Pos\Http\Resources\RestaurantTablesResource;
use Modules\Pos\Jobs\CreateTableReservation;
use Modules\Pos\Jobs\RestaurantTablesCreate;
use Modules\Pos\Jobs\RestaurantTablesDelete;
use Modules\Pos\Jobs\RestaurantTablesUpdate;
use Modules\Pos\Models\RestaurantTable;
use Modules\Pos\Services\TableReservationService;

class RestaurantTablesController extends ApiController
{

    protected $reservationService;

    public function __construct(TableReservationService $reservationService)
    {
        $this->reservationService = $reservationService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $floors = RestaurantTable::when($request->floor_id, function ($q) use ($request) {
            return $q->where('floor_id', $request->floor_id);
        })->when($request->keyword, function ($q) use ($request) {
            return $q->where('code', 'like', '%' . $request->keyword . '%');
        })->collect();

        // if (isset($request->status)) {
        //     $floors = $floors->where('status', $request->status)->toArray();
        // }

        if (isset($request->status)) {
            $filtered = $floors->getCollection()->filter(function ($floor) use ($request) {
                return $floor->status == $request->status;
            })->values(); // Re-index the collection

            // Replace the current collection with the re-indexed one
            $floors->setCollection($filtered);
        }


        $floors = new RestaurantTablesResource($floors);
        return $this->respond($floors->resource);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(RestaurantTablesRequest $request): JsonResponse
    {
        $response = $this->ajaxDispatch(new RestaurantTablesCreate($request));
        if ($response['success']) {
            $table = RestaurantTable::find($response['data']['id']);
            return $this->respond(new RestaurantTablesResource($table));
        } else {
            return $this->respondWithError($response, 500);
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
        $floor = RestaurantTable::where('floor_id', $restaurant_table)->collect();
        return $this->respond(RestaurantTablesResource::collection($floor));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(RestaurantTablesUpdateRequest $request, $restaurant_table): JsonResponse
    {
        $table = RestaurantTable::find($restaurant_table);

        if (!$table) {
            return $this->respondWithError($table, 404);
        }

        $response = $this->ajaxDispatch(new RestaurantTablesUpdate($table, $request));
        if ($response['success']) {
            return $this->respond(new RestaurantTablesResource($table));
        } else {
            return $this->respondWithError($response, 500);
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
        return $this->respond($response);
    }

    public function availableSlots($tableId, RestaurantTablesTimeSlotsRequest $request)
    {
        $date = DateTime::createFromFormat('Y-m-d', $request->date);

        $availableSlots = $this->reservationService->getAvailableTimeSlots($date, $tableId);

        return $this->respond($availableSlots);
    }

    public function createReservation(RestaurantTablesCreateReservationRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateTableReservation($request));
        return $this->respond($response);
    }
}
