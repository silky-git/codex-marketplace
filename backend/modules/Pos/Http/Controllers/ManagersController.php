<?php

namespace Modules\Pos\Http\Controllers;

use App\Models\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Abstracts\Http\Controller;

class ManagersController extends Controller
{
    private const MANAGERS = ['manager', 'admin'];
    /**
     * Display a listing of the users with manager access.
     *
     * @return Response
     */
    public function __invoke()
    {
        $managers = User::whereHas('roles', function ($query) {
            $query->where(function ($query) {
                foreach (self::MANAGERS as $managerRole) {
                    foreach (language()->allowed() as $locale => $language) {
                        $query->orWhere('name->' . $locale . '', $managerRole);
                    }
                }
            });
        })
            ->select('id', 'email')->get();

        return response($managers);
    }
}
