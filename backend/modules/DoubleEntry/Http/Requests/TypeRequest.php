<?php

namespace Modules\DoubleEntry\Http\Requests;

use App\Abstracts\Http\FormRequest;

class TypeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string',
            'class_id'=> 'required|exists:double_entry_classes,id',
            'company_id'=> 'required',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge(['company_id'=>company_id()]);
    }
}
