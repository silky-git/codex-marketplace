<?php

namespace Modules\CostCenters\Http\Requests;

use App\Abstracts\Http\FormRequest;
use Illuminate\Validation\Rule;

class CostCenterRequest extends FormRequest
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
        $rules = [];
        $id = $this->cost_center ?? null;

        if (gettype($this->name) == 'array') {
            $rules['name.' . str_replace("-", "_", app()->getLocale())] = [
                'required'
            ];
        } else {
            $rules['name'] = ['required', 'string'];
        }


        $rules["code"] = ["required", Rule::unique('cost_centers_accounts', 'code')->ignore($id)];
        $rules["description"] = "nullable";
        $rules["is_sub_cost_center"] = "nullable";
        $rules["parent_id"] = "nullable|required_if:is_sub_cost_center,1|exists:cost_centers_accounts,id";

        return $rules;
    }


    public function messages()
    {
        return [
            "name." . str_replace("-", "_", app()->getLocale()) . ".required" => trans("validation.required", ["attribute" => "name"]),
        ];
    }
}
