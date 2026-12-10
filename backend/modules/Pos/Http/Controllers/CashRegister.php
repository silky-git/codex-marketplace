<?php

namespace Modules\Pos\Http\Controllers;

use App\Abstracts\Http\Controller;
use Modules\Pos\Models\CashRegister as ModelsCashRegister;
use Illuminate\Support\Facades\Gate;

class CashRegister extends Controller
{

    /**
     * Get a listing of the cash Register Data.
     *
     * @return \Illuminate\Http\Response
     */
    public function shift()
    {
        // Check if the user is authorized to view all data

        $cashRegisters = ModelsCashRegister::when((!user()->hasRole('admin') &&  !user()->hasRole('manager') && !user()->hasRole('accountant')), function ($query) {
             $query->where('user_id', user()->id);
        })->orderBy("created_at", "DESC")->collect();


        return view('pos::cash-register.cash-register', compact('cashRegisters'));
    }
}
