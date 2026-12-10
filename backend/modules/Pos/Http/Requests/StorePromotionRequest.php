<?php

namespace Modules\Pos\Http\Requests;

use App\Abstracts\Http\FormRequest;
use Illuminate\Validation\Rule;


class StorePromotionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type' => 'required',
            'discount_percentage' => 'required|integer',
            'items_ids' => 'array|required|min:1',
            'start_date' => 'required',
            'start_time' => 'required',
            'end_date' => 'required',
            'end_time' => 'required',
            'days' => 'array|required|min:1',
        ];
    }
}
