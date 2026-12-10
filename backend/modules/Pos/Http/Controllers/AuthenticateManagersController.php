<?php

namespace Modules\Pos\Http\Controllers;

use App\Abstracts\Http\Controller;
use Modules\Pos\Http\Requests\AuthenticateManagerRequest;

class AuthenticateManagersController extends Controller
{
   public function authenticate(AuthenticateManagerRequest $request) {
        if( auth()->validate($request->only('email', 'password')) ) {
            return response('Authorized Successfully');
        }

        return response('Unauthorized', 401);
   }
   
   public function shouldValidate() {
        if(!setting('pos.general.validate_managers_access', false) || user()->hasRole(['admin', 'manager'])) {
            return response('Authorized Successfully');
        };

        return response('Unauthorized', 401);
   }
}
