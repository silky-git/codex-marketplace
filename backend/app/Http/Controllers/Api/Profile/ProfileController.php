<?php

namespace App\Http\Controllers\Api\Profile;

use App\Traits\Cloud;
use App\Traits\Uploads;
use App\Models\Auth\User;
use App\Jobs\Auth\UpdateUser;
use App\Models\Common\Company;
use App\Abstracts\Http\ApiController;
use App\Http\Requests\Auth\User as Request;
use App\Http\Resources\Api\ProfileResource;

class ProfileController extends ApiController
{

    use Cloud, Uploads;

    public function __construct()
    {
        $this->middleware('permission:read-auth-users|read-auth-profile')->only('show');
        $this->middleware('permission:update-auth-users|update-auth-profile')->only('update');
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        if(empty($user)){
            return $this->respondNotFound(404);
         }
         
        $company = company();
        if (!($company->users->contains($user))) {
            return  $this->respondUnAuthorizedRequest(403,"something went wrong");
        } //check if current company can edit this user

        

        if (!user()->can('update-auth-profile') || ($user->id != user()->id)) {
            return   $this->respondUnAuthorizedRequest(403,"something went wrong");
        }

        return $this->respond(new ProfileResource($user), __("Data Found..."));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(User $user, Request $request)
    {
        if (user()->cannot('update-auth-profile') || $user->id != user()->id) {
            return   $this->respondUnAuthorizedRequest(403,"something went wrong");
        }

        $response = $this->ajaxDispatch(new UpdateUser($user, $request));

        if ($response['success']) {
            $message = trans('messages.success.updated', ['type' => $user->name]);
            $response["message"] = $message;
            $response["data"] = new ProfileResource($response["data"]);

            return $this->respond($response);
        }

        return $this->respondWithError($response, 500);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
