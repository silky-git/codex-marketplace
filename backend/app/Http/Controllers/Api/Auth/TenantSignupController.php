<?php

namespace App\Http\Controllers\Api\Auth;

use App\Abstracts\Http\ApiController;
use App\Exceptions\Common\WatheqCrException;
// use App\Http\Requests\Auth\SignupRequest;
use App\Jobs\Auth\NewUser;
use App\Jobs\Common\CreateCompany;
use App\Services\WathqService;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Api\Auth\TenantSignupRequest;
use Illuminate\Http\Request;

class TenantSignupController extends ApiController
{
    protected $wathqService;

    public function __construct(WathqService $wathqService)
    {
        $this->wathqService = $wathqService;
    }

    /**
     * Create a new tenant (company) and initial user via API.
     */
    public function store(TenantSignupRequest $request)
    {
        // return response()->json(['message' => 'Tenant created successfully.',"data"=> $request->all() ]);

        try {
            DB::beginTransaction();

            $phoneNumber = $request->phone_code . $request->phone;
            $request['phone_number'] = $phoneNumber;

            // Create company (tenant)
            $company = $this->createCompany($request);

            // Optional CR verification
            $crData = [
                'cr_number' => $request->cr_number,
                'cr_expire_date' => $request->cr_expire_date,
            ];
            // Uncomment if CR validation is required for API as well
            // $this->wathqService->validateCrNumberAndExpiryDate($crData);

            // Create initial user
            $name = trim(($request->first_name ?? '') . ' ' . ($request->last_name ?? ''));
            $this->createUser(
                $request->email,
                $phoneNumber,
                $request->password,
                $request->locale,
                $company,
                $request->username,
                $name
            );


            $this->installModules($company);

            DB::commit();


            $subscription = $company->subscription;

            return response()->json([
                'status' => true,
                'message' => trans('auth.registration_company'),
                'data' => [
                    'company_id' => $company->id,
                    "store_name" => $company->company_name?->value ?? '',

                    "subscription" => $subscription ? [
                        "id"         => $subscription->id,
                        "company_id" => $subscription->company_id,
                        "plan_id"    => $subscription->plan_id,
                        "plan_name"  => $subscription->plan?->name['en-GB']
                            ?? $subscription->plan?->name
                            ?? null,
                        "features"   => json_decode($subscription->features, true),
                        "start_date" => $subscription->start_date,
                        "end_date"   => $subscription->end_date,
                        "enabled"    => (bool) $subscription->enabled,
                        "is_valid"   => $subscription->is_valid,
                    ] : null,

                ],
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();

            $message = trans('auth.registration_faild');
            if ($e instanceof WatheqCrException) {
                $message = $e->getMessage();
            }

            \Log::error("Signup failed: ", [
                "message" => $e->getMessage(),
                "trace"   => $e->getTraceAsString(),
                "file"    => $e->getFile(),
                "line"    => $e->getLine(),
            ]);

            return response()->json([
                'status' => false,
                'message' => "Signup failed. Please try again later.",
                'data' => null,
            ], 500);
        }
    }

    protected function createCompany($request)
    {
        return dispatch_sync(new CreateCompany([
            'domain' => '',
            'enabled' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'cr_number' => optional($request)->cr_number,
            'cr_expire_date' => optional($request)->cr_expire_date,
            'vat_number' => optional($request)->vat_number,
            'store_name' => optional($request)->store_name,
            'phone_number' => optional($request)->phone_number,
            'city' => optional($request)->city,
            'street' => optional($request)->street,
            'locale' => optional($request)->locale,
            'currency' => optional($request)->currency,
            'main_company_category' => optional($request)->main_company_category,
            'company_category' => optional($request)->company_category,
            'address' => optional($request)->address,
            'city' => optional($request)->city,
            'country' => optional($request)->country,
            'created_from' => 'api',
            'data' => json_encode($request->only(['partner_group', 'partner_user', 'created_from', "onboarding_order_id", "transaction_ref"])),
            "subscription" => optional($request)->subscription ?? [],
        ]));
    }

    protected function createUser($email, $phone, $password, $locale, $company, $username, $name = null)
    {
        dispatch_sync(new NewUser([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'locale' => $locale,
            'phone' => $phone,
            'companies' => [$company->id],
            'roles' => [$company->roles()->first()->id],
            'enabled' => '1',
        ]));
    }

    protected function installModules($company)
    {
        // Check company is not empty
        if (empty($company)) {
            return;
        }

        \Artisan::call('pos:install', [
            'company'   => $company->id,
            '--modules'  => 'aged-receivables-payables,amount-in-words,composite-items,custom-fields,customer-vendor-balances,employees,offline-payments,receivables-payables,sales-metrics,salesperson,time-to-get-paid,vendor-statement',
            '--force'   => true,
        ]);
    }

    public function generateApiToken(Request $request)
    {
        try {
            \Artisan::call('tokens:issue', [
                '--name'      => $request->get('name', 'tenant_signup_token'),
                '--scopes'  => ['tenant_signup'],
                '--days'    => 1800,
            ]);


            $output = \Artisan::output();
            //get the plain token from the output
            preg_match('/Plain Token:\s+([a-f0-9]+)/', $output, $matches);
            $plainToken = $matches[1] ?? null;

            return response()->json([
                'status' => true,
                'message' => $request->get('name', 'tenant_signup_token') . " API Token generated successfully.",
                'data' => [
                    'api_token' => $plainToken,
                ],
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => "API Token generation failed. Please try again later.",
                'data' => null,
            ], 500);
        }
    }
}
