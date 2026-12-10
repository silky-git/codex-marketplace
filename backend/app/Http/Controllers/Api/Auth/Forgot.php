<?php


namespace App\Http\Controllers\Api\Auth;

use App\Abstracts\Http\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;


class Forgot extends ApiController
{
    use SendsPasswordResetEmails;

    /**
     * Send a reset link to the given user.
     *
     * @param  \Illuminate\Http\Request $request
     *
     */
    public function store(Request $request)
    {
        $this->validateEmail($request);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $response = $this->broker()->sendResetLink(
            $request->only('email')
        );

        return $response == Password::RESET_LINK_SENT
            ? $this->sendResetLinkResponse($response)
            : $this->sendResetLinkFailedResponse($request, $response);
    }

    /**
     * Get the response for a successful password reset link.
     *
     * @param  \Illuminate\Http\Request
     * @param  string  $response
     */
    protected function sendResetLinkResponse($response)
    {
        $response = [
            'status' => null,
            'success' => true,
            'error' => false,
            'message' => trans('passwords.sent'),
            'data' => null,
        ];

        return $this->respondWithMessage($response);
    }

    /**
     * Get the response for a failed password reset link.
     *
     * @param  \Illuminate\Http\Request
     * @param  string  $response
     */
    protected function sendResetLinkFailedResponse($response)
    {
        $response = [
            'status' => null,
            'success' => false,
            'error' => true,
            'message' => trans('passwords.user'),
            'data' => null,
        ];

        return $this->respondWithError($response, 500);
    }
}
