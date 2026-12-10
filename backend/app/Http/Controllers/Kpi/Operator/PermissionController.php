<?php

namespace App\Http\Controllers\Kpi\Operator;

use App\Abstracts\Http\Controller;
use App\Models\Kpi\Auth\OperatorPermission;

class PermissionController extends Controller
{
    /**
     * List all system permissions
     */
    public function __invoke()
    {
        return response()->json([
            'data' => OperatorPermission::orderBy('name')->get([
                'id',
                'name',
                'display_name',
                'description',
            ]),
        ]);
    }
}
