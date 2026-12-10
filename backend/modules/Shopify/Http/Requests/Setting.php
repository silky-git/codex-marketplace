<?php

namespace Modules\Shopify\Http\Requests;

use App\Abstracts\Http\FormRequest as Request;

class Setting extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'url' => 'required|string',
            'type' => 'required|string',
            'account_id' => 'required|integer',
            'product_category_id' => 'required|integer',
            'invoice_category_id' => 'required|integer',
        ];

        $type = $this->request->get('type');

        if ($type == 'public') {
            $rules['access_token'] = 'required|string';
        } elseif ($type == 'private') {
            $rules['api_key'] = 'required|string';
            $rules['api_password'] = 'required|string';
            $rules['shared_secret'] = 'required|string';
        }

        return $rules;
    }
}
