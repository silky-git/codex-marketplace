<?php

namespace Modules\Pos\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Utilities\ResponseBuilder;
use Modules\Pos\Models\CashRegister;

class RegisterCloseMiddleware
{

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {

        if( CashRegister::getCurrentShift() == null) {
            if($request->is(''. company_id().'/api/pos/*')) {
                return $this->respondWithError(__('pos::cash-register.message.register_closed'), 403);
            } else {
                return redirect()->route('pos.cash-register.create');
            }
        }

        return $next($request);
    }

    public function respondWithError($msg = null, $api_code = 500)
    {
        return ResponseBuilder::asError($api_code)->withMessage($msg['message'] ?? $msg)->withHttpCode($api_code)->build();
    }

}
