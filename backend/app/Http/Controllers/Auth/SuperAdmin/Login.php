<?php

namespace App\Http\Controllers\Auth\SuperAdmin;

use App\Abstracts\Http\Controller;
use App\Http\Requests\Auth\Login as Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Str;

class Login extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = 'admin-dashboard';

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
        return view('auth.login.loginAdmin');
    }

    public function login(Request $request)
    {
        // Attempt to login
        if (! auth()->guard('admin')->attempt($request->only('email', 'password'), $request->get('remember', false))) {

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
        $user = admin();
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
        $url = route('admin.dashboard');
        return response()->json([
            'status' => null,
            'success' => true,
            'error' => false,
            'message' => trans('auth.login_redirect'),
            'data' => null,
            'redirect' => url($url),
        ]);
        // return redirect()->route('admin.dashboard');
    }

    public function destroy()
    {
        $this->logout();
        return redirect()->route('adminLogin');
    }

    public function logout()
    {
        auth()->guard('admin')->logout();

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
