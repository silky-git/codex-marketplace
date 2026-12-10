<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use App\Traits\Jobs;
use Modules\Marketplace\Http\Requests\AddressRequest;
use Modules\Marketplace\Http\Resources\AddressResource;
use Modules\Marketplace\Jobs\Addresses\CreateAddress;
use Modules\Marketplace\Jobs\Addresses\DeleteAddress;
use Modules\Marketplace\Jobs\Addresses\UpdateAddress;
use Modules\Marketplace\Models\Address;

class AddressController extends Controller
{
    use Jobs;
    public function __construct() {}
    public function index()
    {
        $addresses = Address::where('company_id', company_id())->when(
            request()->has('type') && in_array(request()->type, ['billing', 'shipping']),
            function ($q) {
                $q->where('type', request()->type);
            }
        )->collect();
        return response()->json([
            "success" => true,
            "code" => 200,
            "message" => "success",
            'data' => AddressResource::collection($addresses)
        ]);
    }
    public function store(AddressRequest $request)
    {
        $response = $this->ajaxDispatch(new CreateAddress($request));

        return response()->json([
            "success" => true,
            "code" => 200,
            "message" => "successfully_created",
            'data' => []
        ]);
    }

    public function show(Address $address)
    {
        return new AddressResource($address);
    }

    public function update(AddressRequest $request, Address $address)
    {
        $response = $this->ajaxDispatch(new UpdateAddress($address, $request));

        return response()->json([
            "success" => true,
            "code" => 200,
            "message" => "successfully_updated",
            'data' => []
        ]);
    }

    public function destroy($id)
    {
        $response = Address::find($id);
        if ($response->defult == 1) {
            return response()->json([
                "success" => false,
                "code" => 201,
                "message" => "default address cannot be deleted",
                'data' => []
            ]);
        } else {
            $response->delete();
            return response()->json([
                "success" => true,
                "code" => 200,
                "message" => "successfully_deleted",
                'data' => []
            ]);
        }
    }

    public function updateDefultAddres($addresID)
    {
        $address = Address::find($addresID);
        $this->setAllAddressNonDefult(); //set all address not default
        $address->update([
            'defult'    => 1
        ]);
        return response()->json([
            "success" => true,
            "code" => 200,
            "message" => "successfully_updated",
            'data' => []
        ]);
    }

    public function setAllAddressNonDefult()
    {
        Address::where('company_id', company_id())->update([
            'defult'    => 0
        ]);
    }
}
