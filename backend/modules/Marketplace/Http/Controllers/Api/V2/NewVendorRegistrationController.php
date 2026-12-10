<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use App\Abstracts\Http\Controller;
use App\Models\Auth\User;
use App\Jobs\Auth\NewUser;
use App\Jobs\Common\CreateCompany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Services\WathqService;
use App\Exceptions\Common\WatheqCrException;

class NewVendorRegistrationController extends Controller
{


    protected $wathqService;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(WathqService $wathqService)
    {
        $this->wathqService = $wathqService;

    }
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $validator = Validator::make($request->all(), [
                'username'       => 'required|string|unique:users,username|max:255',
                'first_name'     => 'required|string|max:255',
                'last_name'      => 'required|string|max:255',
                'email'          => 'required|email|unique:users,email',
                'password'       => 'required|min:8|confirmed',
                'cr_number'      => 'required|digits:10',
                'cr_expire_date' => 'required|date_format:Y-m-d',
                'vat_exists'     => 'required|boolean',
                'vat_number'     => 'required_if:vat_exists,true|nullable|digits:15|regex:/^3.*3$/',
                'store_name'     => 'required|string|max:255',
                'mobile_phone'   => 'required|digits:9',
                'city'           => 'required|string',
                'industrial_city' => 'nullable|string|max:255',
                'street'         => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }

            $company = dispatch_sync(new CreateCompany([
                'enabled'        => '0',
                'type'           => 'vendor',
                'created_from'   => 'api',
                'created_at'     => Carbon::now(),
            ]));

            $crData['cr_name'] = $request->cr_number;
            $crData['cr_expire_date'] = $request->cr_expire_date;

            $this->wathqService->validateCrNumberAndExpiryDate($crData);


            setting([
                'company.name'          => $request->store_name,
                'vendor.cr_number'      => $request->cr_number,
                'vendor.cr_expire_date' => $request->cr_expire_date,
                'vendor.vat_number'     => $request->vat_exists ? $request->vat_number : 'N/A',
                'vendor.mobile'         => $request->mobile_phone,
                'vendor.city'           => $request->city,
                'vendor.street'         => $request->street,
                'vendor.industrial_city' => $request->industrial_city,
            ], $company->id)->save();

            $data = \DB::table('operator_users')
                ->where('enabled', 1)
                ->get()
                ->map(function ($u) use ($company) {
                    return [
                        'operator_id' => $u->id,
                        'company_id'       => $company->id,
                    ];
                })
                ->toArray();

            if (!empty($data)) {
                \DB::table('operator_companies')->upsert(
                    $data,
                    ['operator_id', 'company_id'], // unique keys
                );
            }

            $fullName = $request->first_name . ' ' . $request->last_name;

            $newRole = \App\Models\Auth\Role::where('company_id', $company->id)
                ->where('name', 'like', '%Vendor%')
                ->first();

            if (!$newRole) {
                $newRole = \App\Models\Auth\Role::create([
                    'name' => 'Vendor',
                    'company_id' => $company->id,
                    'display_name' => 'Vendor',
                    'description' => 'Vendor Role',
                ]);
            }

            dispatch_sync(new NewUser([
                'username'  => $request->username,
                'name'      => $fullName,
                'email'     => $request->email,
                'password'  => $request->password,
                'phone'     => $request->mobile_phone,
                'companies' => [$company->id],
                'roles'     => [$newRole->id],
                'enabled'   => '0',
            ]));

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Registration successful! Your account is pending approval from the Indeal team."
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            $exceptionMessage = trans("auth.registration_faild");


             if ($e instanceof WatheqCrException) {
                $exceptionMessage = $e->getMessage();
            }

            return response()->json(['success' => false, 'message' => $exceptionMessage], 500);
        }
    }
}
