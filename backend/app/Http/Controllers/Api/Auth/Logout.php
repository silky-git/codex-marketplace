<?php

namespace App\Http\Controllers\Api\Auth;

use App\Models\Common\Company;
use App\Abstracts\Http\ApiController;
use App\Http\Requests\Auth\Login as AuthLogin;
use Illuminate\Http\Request;

class Logout extends ApiController
{
    /**
     * Handle the incoming request.
     * @unauthenticated
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
       $token = $request->user()->token();
       $token->revoke();
       return $this->respondWithMessage('You have been successfully logged out!');
    }
}
