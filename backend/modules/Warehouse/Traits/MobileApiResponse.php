<?php

declare(strict_types=1);

namespace Modules\Warehouse\Traits;

trait MobileApiResponse
{
    /**
     * Return Api JSON Response
     * @param bool $state,
     * @param string $message,
     * @param int $code,
     * @param ?array $data,
     * @param ?string $error,
     * @param ?array $errors = null
     * 
     */
    public function JsonResponse(
        bool $state,
        string $message,
        int $code,
        ?array $data = null,
        ?string $error = null,
        ?array $errors = null
    ) {
        $json_format = $this->buildJsonResponse(
            $state,
            $message,
            $code,
            $data,
            $error,
            $errors
        );
        return response()->json($json_format, $code);
    }

    /**
     * Build Api JSON Response
     * @param bool $state,
     * @param string $message,
     * @param int $code,
     * @param ?array $data,
     * @param ?string $error = null
     * @param ?array $errors = null
     * @return Array
     */
    public function buildJsonResponse(
        bool $state,
        string $message,
        int $code,
        ?array $data = null,
        ?string $error = null,
        ?array $errors = null
    ): array {
        $result = [
            "state" => $state,
            "message" => $message,
            "code" =>  $code,
            "data" => $data,
            "error" => $error
        ];

        if (!is_null($errors) && is_array($data)) {
            $result['data']['errors'] = $errors;
        }

        return $result;
    }


    /**
     * Translate Text based on the language passed to the request header (lang)
     * @param String $key - translation key
     * @param ?Array $data - extra translation data (optional)
     * @return String
     */
    public function translationsViaReqKey(string $key, array $data = []): string
    {
        $valid_translations = ['en-GB', 'ar-SA', 'ko-KR'];

        $rquested_lang = 'en-GB';

        foreach($valid_translations as $k => $v){

            if(request()->header('lang') && str_contains($v,request()->header('lang'))){
                $rquested_lang = $v;
            }
        }

        return __($key, $data, $rquested_lang);
    }
}
