<?php

namespace Modules\Woocommerce\Http\Controllers\Modals;

use App\Abstracts\Http\Controller;
use Illuminate\Http\JsonResponse;
use Modules\CustomFields\Models\Location;
use Modules\CustomFields\Models\Type;

class CustomFields extends Controller
{
    /**
     * Instantiate a new controller instance.
     */
    public function __construct()
    {
        // Add CRUD permission check
        $this->middleware('permission:create-custom-fields-fields')->only('create', 'store');
        $this->middleware('permission:read-custom-fields-fields')->only('index', 'edit');
        $this->middleware('permission:update-custom-fields-fields')->only('update', 'enable', 'disable');
        $this->middleware('permission:delete-custom-fields-fields')->only('destroy');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return JsonResponse
     * @throws \Throwable
     */
    public function create()
    {
        $types     = Type::pluck('name', 'id')->toArray();
        $locations = Location::pluck('name', 'id')->toArray();

        $orders = [
            'input_start' => trans('custom-fields::general.form.before'),
            'input_end'   => trans('custom-fields::general.form.after'),
        ];

        $shows = [
            'always'    => trans('custom-fields::general.form.shows.always'),
            'never'     => trans('custom-fields::general.form.shows.never'),
            'if_filled' => trans('custom-fields::general.form.shows.if_filled'),
        ];

        $html = view(
            'woocommerce::modals.custom-fields.create',
            compact('types', 'locations', 'orders', 'shows')
        )->render();

        return response()->json(
            [
                'success' => true,
                'error'   => false,
                'message' => 'null',
                'html'    => $html,
            ]
        );
    }
}
