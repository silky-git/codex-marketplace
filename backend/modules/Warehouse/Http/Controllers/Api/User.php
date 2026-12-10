<?php

namespace Modules\Warehouse\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use Modules\Warehouse\Traits\MobileApiResponse;
use Illuminate\Support\Facades\App;
use Modules\Warehouse\Http\Requests\Api\UpdateLocaleRequest;
use Modules\Warehouse\Http\Requests\Api\UpdateUserPasswordRequest;
use Modules\Warehouse\Traits\UserPasswordResetDetails;

class User extends ApiController
{
    use MobileApiResponse, UserPasswordResetDetails;

    # Get Logged in user
    public function user()
    {
        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey('warehouse::api.user_fetched'),
            $code = 200,
            $data = ['user' => user()->load('warehouses')]
        );
    }

    # Get Allowed Alanguages
    public function allowedLanguages()
    {
        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey('warehouse::api.data_fetched'),
            $code = 200,
            $data = [
                'languages' => language()->allowed()
            ]
        );
    }

    # Update User & App Locale
    public function updateLocale(UpdateLocaleRequest $request)
    {
        App::setLocale($request->locale);

        user()->update([
            'locale' => $request->locale
        ]);

        return $this->JsonResponse(
            $state = true,
            $message = $this->translationsViaReqKey('warehouse::api.locale_updated'),
            $code = 201,
            $data = null
        );
    }

    # Update User Password
    public function updatePassword(UpdateUserPasswordRequest $request)
    {
        $response = $this->changeUserPassword(
            $email = user()->email,
            $current_password = $request->current_password,
            $new_password = $request->new_password
        );

        if ($response['status']) {
            return $this->JsonResponse(
                $state = true,
                $message = $this->translationsViaReqKey('warehouse::api.password_updated'),
                $code = 201,
                $data = null
            );
        } else {

            return $this->JsonResponse(
                $state = false,
                $message =  $response['error'] ?? $this->translationsViaReqKey('warehouse::api.password_update_failed'),
                $code = 400,
                $data = null
            );
        }
    }
}
