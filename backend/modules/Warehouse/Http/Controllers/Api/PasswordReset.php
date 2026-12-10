<?php

namespace Modules\Warehouse\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use Modules\Warehouse\Http\Requests\Api\RequestPasswordResetRequest;
use Modules\Warehouse\Traits\MobileApiResponse;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Modules\Warehouse\Http\Requests\Api\UpdatePasswordResetRequest;
use Modules\Warehouse\Http\Requests\Api\VerifyPasswordResetOTPRequest;
use Modules\Warehouse\Traits\UserPasswordResetDetails;

class PasswordReset extends ApiController
{
    use MobileApiResponse, SendsPasswordResetEmails, UserPasswordResetDetails;
    # Request Password Reset
    public function requestPasswordReset(RequestPasswordResetRequest $request)
    {
        $response = $this->generateAndSendOTP($request->email);

        return $response
            ? $this->JsonResponse(
                $state = true,
                $message = $this->translationsViaReqKey('passwords.sent'),
                $code =  201,
                $data = null
            )
            : $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('passwords.user'),
                $code =  500,
                $data = null,
                $error = $this->translationsViaReqKey('passwords.user')
            );
    }

    # Verify User Password Reset OTP
    public function verifyOTP(VerifyPasswordResetOTPRequest $request)
    {
        $response = $this->verifyUserOTP(
            $email = $request->email,
            $otp = $request->code
        );

        return $response
            ? $this->JsonResponse(
                $state = true,
                $message = $this->translationsViaReqKey('warehouse::api.otp_verified'),
                $code =  200,
                $data = null
            )
            : $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('warehouse::api.otp_code_failed'),
                $code =  400,
                $data = null,
                $error = $this->translationsViaReqKey('warehouse::api.otp_code_failed')
            );
    }

    # Update User Password Reset
    public function updatePasswordReset(UpdatePasswordResetRequest $request)
    {
        $response = $this->resetUserPasswordWithoutOTP(
            $email = $request->email,
            $password = $request->new_password,
        );

        return $response
            ? $this->JsonResponse(
                $state = true,
                $message = $this->translationsViaReqKey('passwords.reset'),
                $code =  200,
                $data = null
            )
            : $this->JsonResponse(
                $state = false,
                $message = $this->translationsViaReqKey('passwords.user'),
                $code =  500,
                $data = null,
                $error = $this->translationsViaReqKey('passwords.user')
            );
    }
}
