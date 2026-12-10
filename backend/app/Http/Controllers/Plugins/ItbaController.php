<?php

namespace App\Http\Controllers\Plugins;

use App\Abstracts\Http\ApiController;
use App\Plugins\Itba\ItbaService;
use Illuminate\Http\Request;

class ItbaController extends ApiController
{
    protected $itbaService;

    /**
     * ItbaController constructor.
     *
     * @param ItbaService $itbaService
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->itbaService =  new ItbaService();
            return $next($request);
        });
    }

    /**
     * Search for a reservation by reservation number.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchReservation(Request $request)
    {
        $request->validate([
            'reservationNumber' => 'required|string',
        ]);

        try {
            $reservationNumber = $request->input('reservationNumber');
            $reservation = $this->itbaService->searchReservation($reservationNumber);

            if (!$reservation) {
                return $this->respondNotFound();
            }
            return $this->respond($reservation);
        } catch (\Exception $e) {
            return $this->respondWithError($e->getMessage());
        }
    }
}
