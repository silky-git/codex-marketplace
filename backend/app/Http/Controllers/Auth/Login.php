<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Str;
use App\Models\Common\Company;
use App\Abstracts\Http\Controller;
use App\Http\Requests\Auth\Login as Request;
use App\Services\LoginAttemptRateLimiterService;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Session;

class Login extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    protected $loginRateLimiterService;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(LoginAttemptRateLimiterService $loginRateLimiterService)
    {
        $this->middleware('guest', ['except' => 'destroy']);
        $this->loginRateLimiterService = $loginRateLimiterService;
    }

    public function create()
    {
        return view('auth.login.create');
    }
    public function setLocale()
    {
        // Set locale
        session(['locale' => request('lang')]);
        app()->setLocale(request('lang'));

        return redirect()->route('login');
    }

    public function store(Request $request)
    {
        $this->loginRateLimiterService->recordAttempt();
        if ($this->loginRateLimiterService->isLimitReached()) {
            return response()->json([
                'status' => 429,
                'success' => false,
                'error' => true,
                'message' => $this->loginRateLimiterService->formattedThrottleMessage(),
                'data' => null,
                'redirect' => null,
            ]);
        }

        // Attempt to login
        if (!auth()->attempt($this->credentials($request), $request->get('remember', false))) {
            return response()->json([
                'status' => null,
                'success' => false,
                'error' => true,
                'message' => trans('auth.failed') . ' | ' . $this->loginRateLimiterService->formattedRemainingAttemptsMessage(),
                'data' => null,
                'redirect' => null,
            ]);
        }

        // Get user object
        $user = user();

        // Check if user is enabled
        if (!$user->enabled) {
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

        $company = $user->withoutEvents(function () use ($user) {
            return $user->companies()->enabled()->first();
        });

        // Logout if no company assigned
        if (!$company) {
            $this->logout();

            return response()->json([
                'status' => null,
                'success' => false,
                'error' => true,
                'message' => trans('auth.error.no_company'),
                'data' => null,
                'redirect' => null,
            ]);
        }
        if (config("silky.2fc_enable")) {
            // Generate code and sent it to email
            $user->generateCode();
        }

        // Redirect to portal if is customer
        if ($user->isCustomer()) {
            $path = session('url.intended', '');

            // Path must start with company id and 'portal' prefix
            if (!Str::startsWith($path, $company->id . '/portal')) {
                $path = route('portal.dashboard', ['company_id' => $company->id]);
            }

            if ($request['operator']) {
                session(['operator' => $request['operator']]);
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
    }

    public function destroy()
    {
        $this->logout();

        return redirect()->route('login');
    }

    public function logout()
    {
        auth()->logout();
        Session::forget('user_2fa');
        Session::forget('operator');

        // Session destroy is required if stored in database
        if (config('session.driver') == 'database') {
            $request = app('Illuminate\Http\Request');

            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->getHandler()->destroy($request->session()->getId());
        }
    }

    /**
     * Get the needed authorization credentials from the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function credentials(Request $request)
    {
        $credentials = $request->only('password');

        $name_or_email = $request->input('name_or_email') ?? $request->email;

        $field = filter_var($name_or_email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials[$field] = $name_or_email;

        return $credentials;
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        return 'name_or_email';
    }

    public function accLogin(Request $request)
    {
        // Attempt to login
        if (!auth()->attempt($this->credentials($request), $request->get('remember', false))) {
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
        $user = user();

        // Check if user is enabled
        if (!$user->enabled) {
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

        $company = $user->withoutEvents(function () use ($user) {
            return $user->companies()->enabled()->first();
        });

        // Logout if no company assigned
        if (!$company) {
            $this->logout();

            return response()->json([
                'status' => null,
                'success' => false,
                'error' => true,
                'message' => trans('auth.error.no_company'),
                'data' => null,
                'redirect' => null,
            ]);
        }
        if (config("silky.2fc_enable")) {
            // Generate code and sent it to email
            $user->generateCode();
        }

        // Redirect to portal if is customer
        if ($user->isCustomer()) {
            $path = session('url.intended', '');

            // Path must start with company id and 'portal' prefix
            if (!Str::startsWith($path, $company->id . '/portal')) {
                $path = route('portal.dashboard', ['company_id' => $company->id]);
            }

            if ($request['operator']) {
                session(['operator' => $request['operator']]);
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
    }
}
