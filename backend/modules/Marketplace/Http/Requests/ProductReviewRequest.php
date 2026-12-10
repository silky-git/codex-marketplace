<?php

namespace Modules\Marketplace\Http\Requests;

use App\Abstracts\Http\FormRequest;

class ProductReviewRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
           'item_id'        =>      'required|exists:items,id',
           'rate'           =>      'required|numeric',
           'review'         =>      'required|string',
        ];
    }
}
