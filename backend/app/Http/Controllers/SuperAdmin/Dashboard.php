<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Abstracts\Http\Controller;

class Dashboard extends Controller
{
    public function __construct()
    {
    }
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */

    public function index()
    {

        return view('super-admin.dashboard.index');
    }

}
