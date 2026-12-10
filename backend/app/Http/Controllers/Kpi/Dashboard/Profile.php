<?php

namespace App\Http\Controllers\Kpi\Dashboard;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Auth\Operator as UserRequest;
use App\Models\Kpi\Auth\Operator;
use Illuminate\Support\Facades\Hash;

class Profile extends Controller
{

    protected $redirectTo = 'kpi';

    public function update(Request $request)
    {
        $user = auth()->guard('operator')->user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Operator not found'], 404);
        }

        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
        ]);

        $user->update([
            'name'   => $request->get('name'),
            'email'  => $request->get('email'),
            'locale' => $request->get('language') ?? 'en-GB',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data'    => $user,
            'redirect' => route('kpi.dashboard.index'),
        ]);
    }

     # Update User Password
     public function updatePassword(UserRequest $request)
     {
         $response = $this->changeUserPassword(
             $email = operator()->email,
             $current_password = $request->current_password,
             $new_password = $request->new_password
         );

         if ($response['status']) {
             return response()->json([
                'status' => 200,
                'success' => true,
                'error' => false,
                'data' => trans('warehouse::api.password_update_success'),
            ]);
         } else {

            return response()->json([
                'status' => null,
                'success' => false,
                'error' => true,
                'message' => trans('warehouse::api.password_update_failed'),
                'data' => null,
                // 'redirect' => url(route('kpi.dashboard.profile'))
            ]);
         }
     }

     public function changeUserPassword(
        string $email,
        string $current_password,
        string $new_password
    ): array {

        $user = Operator::where('email', $email)->first();

        if (!$user) {
            return [
                'status' => false,
                'error' => trans("auth.failed")
            ];
        }

        # Make password visible
        $user->makeVisible('password');

        if (!Hash::check($current_password, $user->password)) {
            return [
                'status' => false,
                'error' => trans("auth.failed")
            ];
        } else {
            Operator::where('email', $email)->update([
                'password' => Hash::make($new_password),
            ]);

            return [
                'status' => true,
                'error' => null
            ];
        }
    }

    public function destroy()
    {
        $this->logout();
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

        return response()->json([
                'status' => null,
                'success' => true,
                'error' => false,
                'data' => null,
                'redirect' => url(route('kpi.dashboard.index')),
            ]);
        }


        public function getProfile()
        {
            $operator = auth()->guard('operator')->user();

            return response()->json([
                'status' => null,
                'success' => true,
                'error' => false,
                'data' => $operator,
                'redirect' => url(route('kpi.dashboard.index')),
            ]);
        }

}
