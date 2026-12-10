<?php

namespace App\Http\Controllers\Auth;

use App\Abstracts\Http\Controller;
use App\Models\Auth\UserCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class UsersCode extends Controller
{
    public function __construct()
    {
    }
    public function index()
    {
        return view('auth.login.OTP-code');
    }
    public function store(Request $request)
    {
        $request->validate(['code'=>'required']);

        $find = UserCode::where('user_id', auth()->id())
            ->where('code', $request->code)
            //->where('updated_at', '>=', now()->subMinutes(5))
            ->first();
        if (!is_null($find)&& $find->updated_at >=now()->subMinutes(5))
        {
            $user = user();
            Session::put('user_2fa', auth()->id());
             // Get company info
                $company = user()->companies()->enabled()->first();
              // Redirect to portal if is customer
            if (user()->isCustomer())
            {
                $path = session('url.intended', '');

                // Path must start with company id and 'portal' prefix
                if (!Str::startsWith($path, $company->id . '/portal')) {
                    $path = route('portal.dashboard', ['company_id' => $company->id]);
                }
                return response()->json([
                    'status' => null,
                    'success' => true,
                    'error' => false,
                    'message' => trans('auth.login_redirect'),
                    'data' => null,
                    'redirect' => url($path),
                ]);
            }
            // Redirect to landing page if is user
            $url = route($user->landing_page, ['company_id' => $company->id]);
            return response()->json([
                'status' => null,
                'success' => true,
                'error' => false,
                'message' => trans('auth.login_redirect'),
                'data' => null,
                'redirect' => redirect()->intended($url)->getTargetUrl(),
            ]);
        }elseif(!is_null($find) && $find->updated_at <= now()->subMinutes(5))
        {
            return response()->json([
                'status' => null,
                'success' => false,
                'error' => true,
                'message' => trans('auth.OTP_expired'),
                'data' => null,
                'redirect' => null,
            ]);
        }

        return response()->json([
            'status' => null,
            'success' => false,
            'error' => true,
            'message' => trans('auth.code_invalid'),
            'data' => null,
            'redirect' => null,
        ]);
    }

    public function resend()
    {

        auth()->user()->generateCode();
        Session::put('message_success', trans('auth.sent_OTP_code'));
        return redirect()->route('2fa.index', ['company_id' => company_id()]);

    }
}
