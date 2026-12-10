<?php

namespace Modules\Pos\Http\Controllers;

use App\Traits\Modules;
use App\Abstracts\Http\Controller;

class Users extends Controller
{
    use Modules;

    public function __construct()
    {
        // $this->middleware('permission:read-common-items')->only('index');
    }

    public function index()
    {
        $company = company();

        $users = $company->users()->with('media', 'roles')->collect();

        return $users;
    }
}
