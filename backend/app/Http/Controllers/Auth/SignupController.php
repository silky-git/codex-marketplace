<?php

namespace App\Http\Controllers\Auth;

use Carbon\Carbon;
use App\Models\Auth\User;
use App\Jobs\Auth\NewUser;
use App\Models\UserVerifyToken;
use App\Abstracts\Http\Controller;
use App\Exceptions\Common\WatheqCrException;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Auth\SignupRequest;
use App\Jobs\Common\CreateCompany;
use App\Services\WathqService;

class SignupController extends Controller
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

        if (!request()->is('auth/signup')) {
            $this->middleware('guest');
        }
    }




    public function create()
    {
        return view('auth.register.create');
    }


    public function store(SignupRequest $request)
    {
        try {
            DB::beginTransaction();
            $phoneNumber = $request->phone_code . $request->phone;  // Merge phone code with phone number
            $request['phone_number'] = $phoneNumber;
            $company = $this->createCompany($request);
            $name = $request->first_name . ' ' . $request->last_name;
            $crData['cr_name'] = $request->cr_name;
            $crData['cr_expire_date'] = $request->cr_expire_date;
          //  $this->wathqService->validateCrNumberAndExpiryDate($crData);
            $this->createUser($request->email, $phoneNumber, $request->password, $request->locale, $company, $request->username, $name);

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
            $exceptionMessage = trans("auth.registration_faild");
            if ($e instanceof WatheqCrException) {
                $exceptionMessage = $e->getMessage();
            }
            return response()->json([
                'status' => null,
                'success' => false,
                'error' => true,
                'message' => $exceptionMessage,
                'data' => null,
                'redirect' => null,
            ]);
        }
    }




    public static function createCompany($request = null)
    {
        $comapny = dispatch_sync(new CreateCompany([
            'domain'                =>                      '',
            'enabled'               =>                      '1',
            'created_at'            =>                      Carbon::now(),
            'updated_at'            =>                      Carbon::now(),
            'cr_name'            =>                      optional($request)->cr_name,
            'cr_expire_date'            =>                      optional($request)->cr_expire_date,
            'vat_number'            =>                      optional($request)->vat_number,
            'store_name'            =>                      optional($request)->store_name,
            'phone_number'            =>                      optional($request)->phone_number,
            'city'            =>                      optional($request)->city,
            'street'            =>                      optional($request)->street,
            'locale'            =>                      optional($request)->locale,
        ]));

        return $comapny;
    }

    public static function createUser($email, $phone, $password, $locale, $company, $username, $name = null)
    {
        dispatch_sync(new NewUser([
            'name'                      =>                  $name,
            'username'                  =>                  $username,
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
}
