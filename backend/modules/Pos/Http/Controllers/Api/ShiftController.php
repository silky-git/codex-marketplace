<?php

namespace Modules\Pos\Http\Controllers\Api;

use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Modules\Pos\Jobs\CloseShift;
use Modules\Pos\Jobs\CreateShift;
use Modules\Pos\Models\CashRegister;
use App\Abstracts\Http\ApiController;
use Illuminate\Support\Facades\Hash;
use Modules\Pos\Http\Requests\ShiftCloseRequest;
use Modules\Pos\Http\Requests\ShiftCreateRequest;


class ShiftController extends ApiController
{

    public function __construct()
    {
        $this->middleware('register-close')->only('update');
    }

    /**
     * Get register period summary.
     *
     * @return Response
     */
    public function index()
    {
        $currentShift = CashRegister::getCurrentShift();
        if ($currentShift) {
            $user_name = optional($currentShift->user)->name;
            return $this->respond([
                'id'                   =>        $currentShift->id,
                'start_date'           =>        $currentShift->created_at->format('Y-m-d H:i:s'),
                'now_date'             =>        Carbon::now()->format('Y-m-d H:i:s'),
                'user'                 =>        !empty($user_name) ?  $user_name : "N/A",
                'warehouses'           =>        $currentShift->warehouse->name,
                'warehouse_id'         =>        $currentShift->warehouse->id,
                'closing_amount'       =>        $currentShift->total_close_amount,
                'totals_amount'        =>        $currentShift->totals_amount,
                // 'permissions'          =>        user_permissions()->where('name','LIKE', '%pos-shift%')->get()
            ]);
        }

        return $this->respondNotFound();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ShiftCreateRequest $request
     * @return Response
     */
    public function store(ShiftCreateRequest $request)
    {
        $request['user_id']     = $request->get('user_id', auth()->user()->id);
        $request['created_by']  = auth()->user()->id;

        $currentShift = CashRegister::getCurrentShift();

        if (!$currentShift) {
            $response = $this->ajaxDispatch(new CreateShift($request));

            if ($response['success']) {

                $response['message'] = trans("pos::cash-register.message.success_open");

                return $this->respond($response, $response['message']);
            }

            return $this->respondWithError($response);
        }

        return $this->respondWithMessage(trans("pos::cash-register.message.already_open"));
    }


    /**
     * Update the specified resource.
     *
     * @param  ShiftCloseRequest $request
     * @return Response
     */
    public function update(ShiftCloseRequest $request)
    {
        if (isset($request->password)) {
            $user = auth()->user();
            if (!Hash::check($request->password, $user->password)) {
                return $this->respondUnAuthorizedRequest("401", trans('auth.failed'));
            }
        }

        $currentShift = CashRegister::getCurrentShift();

        $response = $this->ajaxDispatch(new CloseShift($currentShift, $request));

        if ($response['success']) {

            $response['message'] = trans("pos::cash-register.message.success_close");

            return $this->respond($response, $response['message']);
        }

        return $this->respondWithMessage($response['message'] ?? trans("pos::cash-register.message.already_close"));
    }
}
