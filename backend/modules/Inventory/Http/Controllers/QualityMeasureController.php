<?php

namespace Modules\Inventory\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Models\Common\Item;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Inventory\Http\Requests\QualityMeasuresRequest;
use Modules\Inventory\Jobs\Adjustments\CreateAdjustment;
use Modules\Inventory\Jobs\CreateQualityMeasures;
use Modules\Inventory\Models\QualityMeasure;

class QualityMeasureController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $qualityMeasures = QualityMeasure::with('batch', 'item')->paginate();
        return $this->response('inventory::quality-measures.index', compact('qualityMeasures'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $items = Item::pluck('name', 'id');
        return view('inventory::quality-measures.create', compact('items'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     */
    public function store(QualityMeasuresRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateQualityMeasures($request->validated()));

        if ($response['success']) {
            $response['redirect'] = route('inventory.quality-measures.index');

            $message = trans('messages.success.added', ['type' => trans_choice('inventory::general.bundles', 1)]);

            flash($message)->success();
        } else {
            $response['redirect'] = route('inventory.quality-measures.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }

    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('inventory::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('inventory::edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
