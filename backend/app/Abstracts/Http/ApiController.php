<?php

namespace App\Abstracts\Http;

use App\Traits\Jobs;
use App\Traits\Permissions;
use Illuminate\Http\Request;
use App\Traits\Relationships;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Http\JsonResponse;
use App\Utilities\ResponseBuilder;
use Illuminate\Routing\Controller as BaseController;
use App\Exceptions\Http\Resource as ResourceException;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpKernel\Exception\HttpException;

abstract class ApiController extends BaseController
{
    use AuthorizesRequests, Jobs, Permissions, Relationships, ValidatesRequests;

    /**
     * Instantiate a new controller instance.
     */
    public function __construct()
    {
        // $this->assignPermissionsToController();
    }

    public function respondLogin($data, $msg = null)
    {
        $date = Carbon::now();
        $response = [];
        $response['timestamp'] = $date->timestamp;
        $response['timezone'] = $date->tzName;
        $data = array_merge($data, $response);
        return  response($data);
    }

    public function respond($data, $msg = null, $http_code = 200)
    {
        return ResponseBuilder::asSuccess($http_code)->withData($data["data"] ?? $data)->withMessage($data['message'] ?? $msg)->build();
    }

    public function respondWithMessage($msg)
    {
        return ResponseBuilder::asSuccess()->withMessage($msg["message"] ?? $msg)->build();
    }

    public function respondWithError($msg = null, $api_code = 500)
    {
        return ResponseBuilder::asError($api_code)->withMessage($msg['message'] ?? $msg)->withHttpCode($api_code)->build();
    }

    public function respondWithDataError($api_code, $data = [], $msg = null, $http_code = null)
    {
        return ResponseBuilder::asError($api_code)->withData($data)->withMessage($data['message'] ?? $msg)->withHttpCode($http_code)->build();
    }

    public function respondBadRequest($api_code = 400)
    {
        return $this->respondWithError(__("Bad Request"), $api_code);
    }
    public function respondUnAuthorizedRequest($api_code, $msg = "Unauthorized")
    {
        return $this->respondWithError(__($msg), $api_code ?? 401);
    }
    public function respondNotFound($api_code = 404)
    {
        return $this->respondWithError(__("Not Found"), $api_code);
    }

    /**
     * Create the response for when a request fails validation.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  array $errors
     * @return \Symfony\Component\HttpFoundation\Response
     */
    protected function buildFailedValidationResponse(Request $request, array $errors)
    {
        if ($request->expectsJson()) {
            throw new ResourceException('Validation Error', $errors);
        }

        return redirect()->to($this->getRedirectUrl())->withInput($request->input())->withErrors($errors, $this->errorBag());
    }

    /**
     * Respond with a location and a created resource.
     *
     * @param string $location
     * @param object $resource
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function created($location, $resource): JsonResponse
    {
        return $resource
            ->response()
            ->setStatusCode(201)
            ->header('Location', $location);
    }

    /**
     * Respond with a location and an accepted resource.
     *
     * @param string $location
     * @param object $resource
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function accepted($location, $resource): JsonResponse
    {
        return $resource
            ->response()
            ->setStatusCode(202)
            ->header('Location', $location);
    }

    /**
     * Respond with empty content.
     *
     * @return \Illuminate\Http\Response
     */
    public function noContent(): Response
    {
        return (new Response)
            ->setStatusCode(204);
    }

    /**
     * Return an error response.
     *
     * @param string $message
     * @param int    $statusCode
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     *
     * @return void
     */
    public function error($message, $statusCode)
    {
        throw new HttpException($statusCode, $message);
    }

    /**
     * Return a 404 not found error.
     *
     * @param string $message
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     *
     * @return void
     */
    public function errorNotFound($message = 'Not Found')
    {
        $this->error($message, 404);
    }

    /**
     * Return a 400 bad request error.
     *
     * @param string $message
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     *
     * @return void
     */
    public function errorBadRequest($message = 'Bad Request')
    {
        $this->error($message, 400);
    }

    /**
     * Return a 403 forbidden error.
     *
     * @param string $message
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     *
     * @return void
     */
    public function errorForbidden($message = 'Forbidden')
    {
        $this->error($message, 403);
    }

    /**
     * Return a 500 internal server error.
     *
     * @param string $message
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     *
     * @return void
     */
    public function errorInternal($message = 'Internal Error')
    {
        $this->error($message, 500);
    }

    /**
     * Return a 401 unauthorized error.
     *
     * @param string $message
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     *
     * @return void
     */
    public function errorUnauthorized($message = 'Unauthorized')
    {
        $this->error($message, 401);
    }

    /**
     * Return a 405 method not allowed error.
     *
     * @param string $message
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     *
     * @return void
     */
    public function errorMethodNotAllowed($message = 'Method Not Allowed')
    {
        $this->error($message, 405);
    }
}
