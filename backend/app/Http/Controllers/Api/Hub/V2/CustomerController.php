<?php

namespace App\Http\Controllers\Api\Hub\V2;



use App\Abstracts\Http\Controller;
use App\Models\Common\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Resources\Api\ContactResource;
use App\Jobs\Common\CreateContact;
use App\Http\Requests\Common\Contact as ContactRequest;
use App\Jobs\Common\UpdateContact;
use App\Jobs\Common\DeleteContact;


class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);

    }

    public function index(Request $request): JsonResponse
    {
        $name = $request->get("name");
        $search = $request->get("search");
        $limit = $request->get('limit', 10);

        $query = Contact::customer()->with('invoices.transactions');

        if (!empty($name) || !empty($search)) {
            $term = !empty($name) ? $name : $search;
            $likeTerm = '%' . strtolower($term) . '%';

            $query->where(function($q) use ($likeTerm) {
                $q->whereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', [$likeTerm])
                  ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', [$likeTerm])
                  ->orWhereRaw('LOWER(name) LIKE ?', [$likeTerm])
                  ->orWhere("email", "like", $likeTerm)
                  ->orWhere("phone", "like", $likeTerm);
            });
        }

        $customers = $query->latest()->paginate($limit);

        return $this->successResponses(
            ContactResource::collection($customers),
            'Customers retrieved successfully.'
        );
    }



    public function store(ContactRequest $request): JsonResponse
    {
        $request->merge(['type' => Contact::CUSTOMER_TYPE]);

        $response = $this->ajaxDispatch(new CreateContact($request));

        if ($response['success']) {
            return $this->successResponses(
                new ContactResource($response['data']),
                trans('messages.success.added', ['type' => trans_choice('general.customers', 1)])
            );
        }

        return response()->json($response, 400);
    }


    public function show($id): JsonResponse
    {
        $customer = Contact::customer()
            ->with(['invoices.transactions', 'transactions'])
            ->find($id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer not found.'
            ], 404);
        }

        return $this->successResponses(
            new ContactResource($customer),
            'Customer retrieved successfully.'
        );
    }


    public function update(Contact $customer, ContactRequest $request): JsonResponse
    {

        $request->merge(['type' => Contact::CUSTOMER_TYPE]);

        $response = $this->ajaxDispatch(new UpdateContact($customer, $request));

        if ($response['success']) {
            return $this->successResponses(
                new ContactResource($response['data']),
                trans('messages.success.updated', ['type' => $customer->name])
            );
        }

        return response()->json([
            'success' => false,
            'message' => $response['message']
        ], 400);
    }


    public function enable(Contact $customer): JsonResponse
    {
        request()->merge(['enabled' => 1]);

        $response = $this->ajaxDispatch(new UpdateContact($customer, request()));

        if ($response['success']) {
            return $this->successResponses(
                new ContactResource($response['data']),
                trans('messages.success.enabled', ['type' => $customer->name])
            );
        }

        return response()->json($response, 400);
    }

    public function disable(Contact $customer): JsonResponse
    {
        request()->merge(['enabled' => 0]);

        $response = $this->ajaxDispatch(new UpdateContact($customer, request()));

        if ($response['success']) {
            return $this->successResponses(
                new ContactResource($response['data']),
                trans('messages.success.disabled', ['type' => $customer->name])
            );
        }

        return response()->json($response, 400);
    }



    public function destroy(Contact $customer): JsonResponse
    {
        $response = $this->ajaxDispatch(new DeleteContact($customer));

        if ($response['success']) {
            return $this->successResponses(
                null,
                trans('messages.success.deleted', ['type' => $customer->name])
            );
        }

        return response()->json([
            'success' => false,
            'message' => $response['message']
        ], 400);
    }


    public function createInvoice(Contact $customer): JsonResponse
    {
        return $this->successResponses(
            new ContactResource($customer),
            'Customer data for invoice creation retrieved.'
        );
    }

    public function createIncome(Contact $customer): JsonResponse
    {
        return $this->successResponses([
            'customer' => new ContactResource($customer),
            'transaction_type' => 'income',
            'currency_code' => $customer->currency_code
        ], 'Customer data for income creation retrieved.');
    }




    }
