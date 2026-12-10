<?php

namespace App\Http\Controllers\Api\Tax;

use App\Models\Setting\Tax;
use Illuminate\Http\Request as FormRequest;
use App\Jobs\Setting\CreateTax;
use App\Jobs\Setting\UpdateTax;
use App\Abstracts\Http\ApiController;
use App\Jobs\Setting\DeleteTax;
use App\Http\Resources\Setting\Tax as Resource;
use App\Http\Requests\Setting\Tax as Request;

class TaxController extends ApiController
{

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $taxes = Tax::collect();

        $taxes = new Resource($taxes);
        
        return $this->respond($taxes->resource, __("Successfully retrieved data!"));
    }


    /**
     * Show the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show(Tax $tax)
    {
        $tax = new Resource($tax);
        
        return $this->respond($tax->resource, __("Successfully retrieved data!"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $response = $this->ajaxDispatch(new CreateTax($request));

        if ($response['success']) {

            $response["message"] = trans('messages.success.added', ['type' => trans_choice('general.tax', 1)]);

            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }    

    // TODO: Fix Call to a member function items() on null
    // /**
    //  * Update the specified resource in storage.
    //  *
    //  * @param Request $request
    //  * @param int $id
    //  * @return Response
    //  */
    // public function update(Request $request, $id)
    // {
    //     $response = $this->ajaxDispatch(new UpdateTax($id, $request));

    //     if ($response['success']) {

    //         $response["message"] = trans('messages.success.updated', ['type' => "Tax"]);

    //         return $this->respond($response);
    //     }

    //     return $this->respondWithError($response, 500);
    // }

    // TODO: Fix Call to a member function items() on null
    // /**
    //  * Remove the specified resource from storage.
    //  *
    //  * @param int $id
    //  * @return Response
    //  */
    // public function destroy($id)
    // {
    //     $response = $this->ajaxDispatch(new DeleteTax($id));

    //     if ($response['success']) {

    //         $response['message'] = trans('messages.success.deleted', ['type' => "Tax"]);

    //         return $this->respond($response);
    //     }

    //     return $this->respondWithError($response, 500);
    // }
}
