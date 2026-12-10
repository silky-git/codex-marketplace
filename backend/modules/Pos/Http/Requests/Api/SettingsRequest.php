<?php

namespace Modules\Pos\Http\Requests\Api;

use App\Abstracts\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "enable_soft_pos" => "required|boolean"
        ];
    }
}
