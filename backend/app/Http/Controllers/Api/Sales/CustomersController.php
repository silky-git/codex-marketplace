<?php

/*
* Sales customers managment API
*/

namespace App\Http\Controllers\Api\sales;

use App\Abstracts\Http\ApiController;
use App\Http\Requests\Api\CreateImportCustomerRequest;
use App\Jobs\Common\CreateContact;
use App\Jobs\Common\DeleteContact;
use App\Jobs\Common\UpdateContact;
use App\Models\Common\Contact;
use App\Traits\Contacts;
use App\Http\Requests\Common\Contact as Request;
use App\Http\Resources\Api\ContactResource;
use App\Jobs\Sales\CreateImportCustomer;
use Illuminate\Http\JsonResponse;

class CustomersController extends ApiController
{
    use Contacts;

    public function __construct()
    {
        $this->middleware('subscription:customers')->only('store');
        $this->middleware('permission:read-pos-api-customers')->only('index', 'show');
        $this->middleware('permission:create-pos-api-customers')->only('store', 'import');
        $this->middleware('permission:update-pos-api-customers')->only('update');
        $this->middleware('permission:delete-pos-api-customers')->only('destroy');
    }

    /**
     * @var string
     */
    public $type = Contact::CUSTOMER_TYPE;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $request = request()->all();

        $customers = Contact::when(isset($request['keyword']), function ($q) use ($request) {
            return $q->where('name->en-GB', 'like', '%' . $request['keyword'] . '%')->orWhere('name->ar-SA', 'like', '%' . $request['keyword'] . '%')
                ->orWhere('phone', 'like', '%' . $request['keyword'] . '%');
        })->customer()->enabled();
        if (request()->has('transactions')) {
            $customers->with('invoices.transactions');
        }

        // Check if pagination is required default is true
        if (request()->has('all')) {
            $customers = $customers->get();
        } else {
            $customers = $customers->paginate();
        }

        // foreach($customers as $customer){
        //     $customer['permissions'] = user_permissions()->where('name','LIKE', '%sales-customers%')->get();
        // }

        $customers = ContactResource::collection($customers)->resource;

        return $this->respond($customers, __("Successfully retrieved data!"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $response = $this->ajaxDispatch(new CreateContact($request));

        if ($response['success']) {

            $response["message"] = trans('messages.success.added', ['type' => trans_choice('general.customers', 1)]);

            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }

    /**
     * Show the specified resource.
     *
     * @param Contact $customer
     *
     * @return Response
     */
    public function show(Contact $customer)
    {
        $customer = $customer->load('invoices.transactions');

        return $this->respond($customer, __("Successfully retrieved Customer!"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Request  $request
     * @param  Contact  $customer
     *
     * @return Response
     */
    public function update(Contact $customer, Request $request)
    {
        $response = $this->ajaxDispatch(new UpdateContact($customer, $request));

        if ($response['success']) {

            $response["message"] = trans('messages.success.updated', ['type' => $customer->name]);

            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Contact  $customer
     *
     * @return Response
     */
    public function destroy(Contact $customer)
    {
        $response = $this->ajaxDispatch(new DeleteContact($customer));

        if ($response['success']) {
            $response['message'] = trans('messages.success.deleted', ['type' => $customer->name]);

            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }

    /**
     * Store a newly created resource in storage.
     * @param CreateImportCustomerRequest $request
     * @return Response
     */
    public function import(CreateImportCustomerRequest $requests): JsonResponse
    {
        $response = $this->ajaxDispatch(new CreateImportCustomer($requests));

        if ($response['success']) {

            return $this->respond(new ContactResource($response));
        }

        return $this->respondWithError($response, 500);
    }

    /**
     * Get Customer Creation Data.
     *     
     * @return Response
     */
    public function creationData()
    {
        $response = [
            'car_brands_list' => trans('pos::pos.customer.car_brands_list'),
        ];

        return $this->respond($response);
    }
}
