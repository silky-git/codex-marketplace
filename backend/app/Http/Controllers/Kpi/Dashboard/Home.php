<?php

namespace App\Http\Controllers\Kpi\Dashboard;

use App\Abstracts\Http\Controller;
use App\Models\Kpi\Auth\OperatorCompany;

class Home extends Controller
{

    public function index()
    {
        return view('operator.kpi.layouts.index');
    }


}
