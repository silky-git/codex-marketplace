<?php

namespace Modules\Marketplace\Http\Controllers;

use App\Abstracts\Http\Controller;
use App\Models\Common\Contact;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Marketplace\Http\Requests\CustomerGroupRequest;
use Modules\Marketplace\Models\CustomerGroup;

class CustomerGroupController extends Controller
{

    public function __construct()
    {
    }

    public function index()
    {
        $customers=CustomerGroup::paginate(10);
        return view('marketplace::customergroup.index',compact('customers'));
    }


    public function create()
    {
        $contacts=Contact::all();
        return view('marketplace::customergroup.create',compact('contacts'));
    }


    public function store(CustomerGroupRequest $request)
    {
        $data=$request->only(['name','note','discount_value']);
        $data['company_id']=company_id();
        CustomerGroup::create($data);
        return redirect()->route('marketplace.customer-group.index');
    }


    public function show($id)
    {
        return view('marketplace::show');
    }


    public function edit($id)
    {
        $customer=CustomerGroup::find($id);
        return view('marketplace::customergroup.edit',compact('customer'));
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
     * @param  CustomerGroup $customerGroup
     *
     * @return Response
     */
    public function destroy(CustomerGroup $customerGroup)
    {
        $customerGroup->delete();
        return redirect()->route('marketplace.customer-group.index');
    }
}
