<?php

namespace Modules\Pos\Http\Controllers;

use App\Traits\Jobs;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Modules\Pos\Jobs\CloseShift;
use Modules\Pos\Jobs\CreateShift;
use App\Abstracts\Http\Controller;
use Modules\Pos\Models\CashRegister;
use Modules\Inventory\Models\Warehouse;
use Modules\Pos\Http\Requests\ShiftCloseRequest;
use Modules\Pos\Http\Requests\ShiftCreateRequest;

class Shift extends Controller
{
    use Jobs;

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        if( CashRegister::getCurrentShift()) {
            return redirect()->route('pos.pos');
        }

        $warehouses = Warehouse::enabled()->pluck('name', 'id');

        return view('pos::cash-register.create', compact('warehouses'));
    }

    public function close()
    {
        if( !CashRegister::getCurrentShift()) {
            return redirect()->route('pos.cash-register.create');
        }

        $transactions = CashRegister::getCurrentShift();

        $open_amount = $transactions->Open()->leftJoin('cash_register_transactions', 'cash_registers.id', '=', 'cash_register_transactions.cash_registers_id')->whereNull('document_id')->first('amount')->amount ?? null;

        return view('pos::cash-register.close', compact('transactions', 'open_amount'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ShiftCreateRequest $request
     * @return Response
     */
    public function store(ShiftCreateRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateShift($request));

        if( $response['success'] ) {

            $response['message'] = trans("pos::cash-register.message.success_open");
            $response['redirect'] = route('pos.pos');
            flash($response['message'])->success();

        }else{

            $response['redirect'] = route('pos.cash-register.create');
            flash(trans('pos::general.error_shift'))->error()->important();

        }

        return response()->json($response);
    }


    /**
     * Update the specified resource.
     *
     * @param  ShiftCloseRequest $request
     * @return Response
     */
    public function update(ShiftCloseRequest $request){
        $currentShift = CashRegister::getCurrentShift();
        $response = $this->ajaxDispatch(new CloseShift($currentShift, $request));

        if( $response['success'] ) {

            $response['message'] = trans("pos::cash-register.message.success_close");
            $response['redirect'] = route('pos.cash-register.create');
        }

        return response()->json($response);
    }


    /**
     * Get register period summary.
     *
     * @return Response
     */
    public function summary(){

        $transactions = CashRegister::getCurrentShift();

        $open_amount = $transactions->Open()->leftJoin('cash_register_transactions', 'cash_registers.id', '=', 'cash_register_transactions.cash_registers_id')->whereNull('document_id')->first('amount')->amount ?? null;
        // $refund_amount = $transactions->Open()->leftJoin('cash_register_transactions', 'cash_registers.id', '=', 'cash_register_transactions.cash_registers_id')->where('type', '=', 'credit_note_refund')->sum('amount');

        if( $transactions ){
            return response()->json([
                'startDate'            =>        $transactions->created_at->format('Y-m-d H:i:s'),
                'nowDate'              =>        Carbon::now()->format('Y-m-d H:i:s'),
                'user'                 =>        $transactions->user->name,
                'warehouses'           =>        $transactions->warehouse->name,
                'closing_amount'       =>        $transactions->total_close_amount - $transactions->totals_amount['refund_amount'] ?? 0,
                'totals'               =>        $transactions->totals_amount,
                'refund_amount'        =>        $transactions->totals_amount['refund_amount'],
                'open_amount'          =>        $open_amount,
                'should_close'         =>        $this->should_close(),
            ]);
        }
        return response()->json(['success' => false, 'status' => 404, 'message' => "No session found"]);

    }

    /**
     * Should register close.
     *
     * @return Response
     */
    public function should_close(){

        $transactions = CashRegister::getCurrentShift();

        // Define shift periods
        // TODO: Move to settings table or new shift table
        $shift_periods = [
            'morning' => ['start' => '00:00', 'end' => '12:00'],
            'evening' => ['start' => '12:01', 'end' => '24:00'],
        ];

        // Get current shift period
        $start_shift = Carbon::parse($transactions->created_at)->format('H:i');
        $now = Carbon::now()->format('H:i');
        $start_period = '';
        $now_period = '';

        foreach($shift_periods as $period_name => $period){
            if ($start_shift >= $period['start'] && $start_shift <= $period['end']) {
                $start_period = $period_name;
            }
            if ($now >= $period['start'] && $now <= $period['end']) {
                $now_period = $period_name;
            }
        }
        $settings = ((setting('pos.enable_shift_periods') == "1") ? true : false) ?? false;
        $should_close = $settings ? $start_period != $now_period : false;

        $time_left = $settings ? Carbon::parse($now)->diff(Carbon::parse($shift_periods[$start_period]['end']))->format('%H:%I:%S') : "-1";

        return response()->json(
            [
                'should_close' => $should_close,
                'time_left' => $time_left,
                "shift_periods_enabled" => $settings,
        ]);
    }
}
