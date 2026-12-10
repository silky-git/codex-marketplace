<?php

namespace Modules\Marketplace\Http\Controllers\Auth;

use App\Models\Auth\User;
use App\Jobs\Auth\NewUser;
use Illuminate\Support\Carbon;
use App\Models\UserVerifyToken;
use App\Abstracts\Http\Controller;
use App\Jobs\Common\CreateCompany;
use App\Models\Country;
use Illuminate\Support\Facades\DB;
use Modules\Marketplace\Http\Requests\Auth\SignupRequest;

class SignupController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        if (request()->is('auth/signup*')) {
            return;
        }
        $this->middleware('guest');
    }

    public function create()
    {
        return view('marketplace::auth.signup', ['countries' => $this->mapCountries()]);
    }


    public function store(SignupRequest $request)
    {
        try {
            DB::beginTransaction();
            $phoneNumber = $request->phone_code . $request->phone;  // Merge phone code with phone number

            $request->merge(['type' => 'business']);

            $company = $this->createCompany();

            $this->createUser($request->email, $phoneNumber, $request->password, $request->locale, $company);

            DB::commit();
            return response()->json([
                'status' => 200,
                'success' => true,
                'error' => false,
                'message' => trans("auth.registration_redirect"),
                'data' => null,
                'redirect' => route('user.verify.email'),
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            $response['redirect'] = route('signup');

            return response()->json([
                'status' => null,
                'success' => false,
                'error' => true,
                'message' => trans("auth.registration_faild"),
                'data' => null,
                'redirect' => null,
            ]);
        }
    }

    public static function createCompany()
    {

        $request = request();
        $merchantData = $request->only([
            'store_name', 'cr_number', 'vat_number', 'partner_group',
            'partner_user', 'created_from', "onboarding_order_id"
        ]);

        $comapny = dispatch_sync(new CreateCompany([
            'domain'                =>                      '',
            'enabled'               =>                      '1',
            'city_id'               =>                      request('city_id'),
            'created_at'            =>                      Carbon::now(),
            'updated_at'            =>                      Carbon::now(),
            'type'                  =>                      'business',
            'is_approved'           =>                      '1',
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
            'country' => optional($request)->country,
            'created_from' => 'api',
            'data' => json_encode($merchantData),
        ]));

        $comapny->is_approved = 1;
        $comapny->save();

        $data = \DB::table('operator_users')
            ->where('enabled', 1)
            ->get()
            ->map(function ($u) use ($comapny) {
                return [
                    'operator_id' => $u->id,
                    'company_id'       => $comapny->id,
                ];
            })
            ->toArray();

        if (!empty($data)) {
            \DB::table('operator_companies')->upsert(
                $data,
                ['operator_id', 'company_id'], // unique keys
            );
        }


        return $comapny;
    }

    public static function createUser($email, $phone, $password, $locale, $company)
    {
        dispatch_sync(new NewUser([
            'name'                      =>                  '',
            'email'                     =>                  $email,
            'password'                  =>                  $password,
            'locale'                    =>                  $locale,
            'phone'                     =>                  $phone,
            'companies'                 =>                  [$company->id],
            'roles'                     =>                  [$company->roles()->first()->id],
            'enabled'                   =>                   '1',
        ]));
    }

    public function verfyMail($token)
    {
        $userID = UserVerifyToken::where('token', $token)->value('user_id');
        $user = User::find($userID);
        $user->email_verified_at = Carbon::now()->format('Y-m-d H:i:s');
        $user->save();

        return view('auth.register.verified-email');
    }

    public function mapCountries()
    {
        return Country::all()->map(function ($country) {
            return [
                'id' => $country->id,
                'name' => $country->name,
            ];
        });
    }
}
