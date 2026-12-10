<?php

namespace App\Http\Controllers\Api\Company;

use App\Abstracts\Http\ApiController;
use App\Http\Requests\Common\Company as Request;
use App\Http\Resources\Api\CompanyResource as Resource;
use App\Jobs\Common\UpdateCompany;
use App\Models\Common\Company;
use App\Traits\Users;

/**
 * @group Companies management
 *
 * APIs for managing Companies
 */
class CompanyController extends ApiController
{
    use Users;

    /**
     * Display the specified resource.
     *
     * @param  Company  $company
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $company = company();

        return $this->respond(new Resource($company), __("Successfully retrieved company!"));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  $company
     * @param  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Company $company, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateCompany($company, $request));

        if ($response['success']) {

            $response["message"] = trans('messages.success.updated', ['type' => trans_choice('general.companies', 1)]);

            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }

}
