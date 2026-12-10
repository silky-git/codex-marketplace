<?php

namespace App\Http\Controllers\SuperAdmin;


use App\Models\Common\Company;
use App\Abstracts\Http\Controller;
use App\Models\Kpi\Auth\OperatorCompany;
use App\Jobs\Operator\Auth\CreateOperatorUser;
use App\Jobs\Operator\Auth\UpdateOperatorUser;
use App\Http\Requests\SuperAdmin\OperatorRequest;
use App\Models\Kpi\Auth\Operator as OperatorUser;


class Operator extends Controller
{

    public function __construct()
    {
        $this->middleware('guest');
    }


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */

    public function index()
    {
        $operators = OperatorUser::orderBy("id", "ASC")->collect();

        return view('super-admin.operator.index', compact('operators'));

    }


    public function show(OperatorUser $operator)
    {
        // $operatorCompanies = OperatorCompany::with('operator')->where('operator_id', $operator->id)->collect();

        // return view('super-admin.operator.show', compact('operatorCompanies'));

    }

    public function create()
    {
        $companies = $this->companies();

        return view('super-admin.operator.create', compact('companies'));
    }


    public function store(OperatorRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateOperatorUser($request));

        if ($response['success']) {
            $response['redirect'] = route('super_admin.operator.index');

            $message = trans('operator.created_successfully');

            flash($message)->success();
        } else {
            $response['redirect'] = route('super_admin.operator.create');

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);
    }


    public function edit($id)
    {
        $operator = OperatorUser::where('id', $id)->first();

        $operatorCompanies = OperatorCompany::withoutGlobalScopes()->where('operator_id', $id)->pluck('company_id');

        $companies = $this->companies();

        return view('super-admin.operator.edit', compact('operator', 'operatorCompanies', 'companies'));
    }


    public function update(OperatorRequest $request, $id)
    {
        $response = $this->ajaxDispatch(new UpdateOperatorUser($request, $id));

        if ($response['success']) {

            $response['redirect'] = route('super_admin.operator.index');

            $message = trans('operator.created_successfully');

            flash($message)->success();

        } else {

            $message = $response['message'];

            flash($message)->error()->important();
        }

        return response()->json($response);

    }



    /**
     * The function retrieves a list of companies and formats them as a key-value pair with the company
     * name as the value and the company ID as the key.
     * 
     * @return The function `companies()` returns a collection of companies with their names and IDs, where
     * the name is the value and the ID is the key. If a company name is null, it is replaced with "N/A".
     * The collection is modified using the `map()` function.
     */
    private function companies()
    {
        $companies = Company::all()->pluck('name', 'id');

        $companies = $companies->map(function ($item, $key) {
            if ($item == null) {
                return $key . ' - ' . "N/A";
            } else {
                return  $key . ' - ' . $item;
            }
        });

        return $companies;
    }
}
