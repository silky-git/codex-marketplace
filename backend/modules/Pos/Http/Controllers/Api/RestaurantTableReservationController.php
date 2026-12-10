<?php

namespace Modules\Pos\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Pos\Http\Resources\RestaurantTablesReservationResource;
use Modules\Pos\Models\RestaurantTableReservation;

class RestaurantTableReservationController extends ApiController
{

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $reservations =  RestaurantTableReservation::with('table')
            ->filterByTable($request->table_id)
            ->filterByUpcomingReservations($request->upcoming_reservations)
            ->filterByStartDate($request->start_date)
            ->filterByStartTime($request->start_time)
            ->filterByStatus($request->status)
            ->filterByNoOfChairs($request->no_of_chairs_from, $request->no_of_chairs_to)
            ->searchByKeyword($request->keyword)
            ->sortByColumn($request->sort_by, $request->sort_type)
            ->collect();
        return $this->respond(RestaurantTablesReservationResource::collection($reservations));
    }
}
