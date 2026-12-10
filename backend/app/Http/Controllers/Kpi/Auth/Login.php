<?php

namespace App\Http\Controllers\Kpi\Auth;

use App\Abstracts\Http\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Http\Requests\Auth\Login as Request;
class Login extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = 'kpi';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
       $this->middleware('guest', ['except' => 'destroy']);
    }

    public function show()
    {
        return view('operator.kpi.login.create');
    }

    public function store(Request $request)
    {
        // Attempt to login
        if (! auth()->guard('operator')->attempt($request->only('email', 'password'), $request->get('remember', false))) {

            return response()->json([
                'status' => null,
                'success' => false,
                'error' => true,
                'message' => trans('auth.failed'),
                'data' => null,
                'redirect' => null,
            ]);
        }

        // Get user object
        $user = operator();

        // Check if user is enabled
        if (! $user->enabled) {

            $this->logout();

            return response()->json([
                'status' => null,
                'success' => false,
                'error' => true,
                'message' => trans('auth.disabled'),
                'data' => null,
                'redirect' => null,
            ]);
        }

        return response()->json([
            'status' => null,
            'success' => true,
            'error' => false,
            'message' => trans('auth.login_redirect'),
            'data' => null,
            'redirect' => url(route('kpi.dashboard.index')),
        ]);
    }

    public function logout()
    {
        auth()->guard('operator')->logout();

        request()->session()->flush();

        // Session destroy is required if stored in database
        if (config('session.driver') == 'database') {
            $request = app('Illuminate\Http\Request');

            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->getHandler()->destroy($request->session()->getId());
        }
    }
}
