<?php

namespace App\Http\Controllers\Api\Auth;

use App\Abstracts\Http\ApiController;
use App\Http\Requests\Auth\SignupRequest;
use App\Jobs\Auth\NewUser;
use App\Jobs\Common\CreateCompany;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\Auth\User as Resource;
use App\Models\Auth\User;

class RegisterCompany extends ApiController
{
    /**
     * Register the user company.
     *
     * @param  App\Http\Requests\Auth\SignupRequest  $request
     */
    public function store(SignupRequest $request)
    {
        try{
            DB::beginTransaction();

            $phoneNumber = $request->phone_code . $request->phone;  // Merge phone code with phone number

            $company = $this->createCompany();

            $this->createUser($request->email, $phoneNumber, $request->password, $request->locale, $company);

            DB::commit();

            $user = User::with('companies', 'permissions', 'roles')->where('email', $request->email)->first();

            return $this->respond(new Resource($user), trans('auth.registration_company'));

        }catch(Exception $e){
            DB::rollback();

            $this->respondWithError(trans('auth.registration_faild'), 500);
        }
    }

    /**
     *  create new company.
     */
    public static function createCompany()  {
        $comapny = dispatch_sync(new CreateCompany([
                'domain'                =>                      '',
                'enabled'               =>                      '1',
                'created_at'            =>                      Carbon::now(),
                'updated_at'            =>                      Carbon::now(),
        ]));

        return $comapny;
    }

    /**
     *  create new user.
     */
    public static function createUser($email, $phone, $password, $locale, $company)
    {
        try{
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
        }catch(Exception $e){
            info($e->getMessage());
        }
    }

}
