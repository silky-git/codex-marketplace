<?php

namespace Modules\CostCenters\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Abstracts\Http\Controller;
use Modules\CostCenters\Models\CostCenter;
use App\Http\Requests\Common\Import as ImportRequest;
use Modules\CostCenters\Exports\CostCenter as Export;
use Modules\CostCenters\Imports\CostCenters as Import;
use Modules\CostCenters\Http\Requests\CostCenterRequest;
use Modules\CostCenters\Jobs\CostCenter\CreateCostCenter;
use Modules\CostCenters\Jobs\CostCenter\DeleteCostCenter;
use Modules\CostCenters\Jobs\CostCenter\UpdateCostCenter;
use Modules\CostCenters\Models\CostCenterLedger;

class Main extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
{
    $query = CostCenter::IsNotSubCostCenter()->with("children");

    $search = $request->get('search');

    if ($search && !empty(trim($search))) {
        $cleanSearch = trim($search, ' "\'');
        $searchTerm = strtolower($cleanSearch);

        $query->searchArabic($searchTerm);
    }

    $cost_centers = $query->collect("id");

    return $this->response('cost-centers::index', compact("cost_centers"));
}

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(Request $request)
    {

        $parents = CostCenter::IsNotSubCostCenter()->pluck('name', 'id')->toArray();
        return view('cost-centers::create', compact("parents"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(CostCenterRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateCostCenter($request));

        if ($response['success']) {
            $response['redirect'] = route('cost-centers.cost-centers.index');

            $message = trans('messages.success.added', ['type' => trans_choice('general.accounts', 1)]);

            flash($message)->success();
        }

        if ($response['error']) {
            $response['redirect'] = route('cost-centers.cost-centers.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }


    public function show(CostCenter $cost_center)
    {
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param  object $cost_center
     * @return Response
     */
    public function edit(CostCenter $cost_center)
    {
        $parents = CostCenter::IsNotSubCostCenter()->pluck('name', 'id')->toArray();

        $cost_center->is_sub_cost_center = $cost_center->parent_id ? true : false;

        return view('cost-centers::edit', compact("cost_center", "parents"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function update(CostCenter $cost_center, CostCenterRequest $request,)
    {
        $response = $this->ajaxDispatch(new UpdateCostCenter($cost_center, $request));

        if ($response['success']) {
            $response['redirect'] = route('cost-centers.cost-centers.index');

            $message = trans('messages.success.updated', ['type' => trans_choice('general.accounts', 1)]);

            flash($message)->success();
        }

        if ($response['error']) {
            $response['redirect'] = route('cost-centers.cost-centers.edit', $cost_center->id);

            flash($response['message'])->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param object $cost_center
     * @return Response
     */
    public function destroy(CostCenter $cost_center)
    {

        $response = $this->ajaxDispatch(new DeleteCostCenter($cost_center));

        $response['redirect'] = route('cost-centers.cost-centers.index');

        if ($response['success']) {
            $message = trans('messages.success.deleted', ['type' => $cost_center->name]);

            flash($message)->success();
        }

        if ($response['error']) {
            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    public function import(ImportRequest $request)
    {
        $response = $this->importExcel(new Import, $request, trans_choice('general.accounts', 2));

        if ($response['success']) {
            $response['redirect'] = route('cost-centers.cost-centers.index');

            flash($response['message'])->success();
        } else {
            $response['redirect'] = route('import.create', ['cost-centers', 'cost-centers']);

            flash($response['message'])->error()->important();
        }

        return response()->json($response);
    }



    public function search(Request $request): JsonResponse
    {
        $cost_centers = CostCenter::where("parent_id", "!=", 0)
            ->get();

        return response()->json(['data' => $cost_centers]);
    }

    /**
     * Export the specified resource.
     *
     * @return Response
     */
    public function export()
    {
        return $this->exportExcel(new Export, trans_choice('general.accounts', 2));
    }
}
