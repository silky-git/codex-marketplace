<?php

namespace Modules\Marketplace\Http\Requests;

use App\Abstracts\Http\FormRequest;

class VendorsReviewRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
           'vendor_id'          =>      'required|exists:companies,id',
           'rate'               =>      'required|numeric',
           'review'             =>      'required|string',
        ];
    }
}
