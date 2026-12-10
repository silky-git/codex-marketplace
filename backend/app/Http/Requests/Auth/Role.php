<?php

namespace App\Http\Requests\Auth;

use App\Abstracts\Http\FormRequest;
use Illuminate\Validation\Rule;

class Role extends FormRequest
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
        // Check if store or update
        if ($this->getMethod() == 'PATCH') {
            $id = is_numeric($this->role) ? $this->role : $this->role->getAttribute('id');

            if (gettype($this->name) == 'array') {
                $rules['name.' . str_replace("-", "_", app()->getLocale())] = ['required', 'string', 'max:191',  Rule::unique('roles')->where(function ($query) {
                    return $query->where('company_id', company_id());
                 })->ignore($id)];

                 $rules['description.' . str_replace("-", "_", app()->getLocale())]  = 'required|string|max:191';
            } else {
                $rules['name'] = ['required', 'string', 'max:191',  Rule::unique('roles')->where(function ($query) {
                    return $query->where('company_id', company_id());
                 })->ignore($id)];

                 $rules['description'] = 'nullable|string|max:191';
            }

            $rules = [
                'display_name' => 'string|max:191',
                'permissions' => 'exists:permissions,id'
            ];

            return $rules;
        } else {
            $id = null;
        }

        if (gettype($this->name) == 'array') {
            $rules['name.' . str_replace("-", "_", app()->getLocale())] =
            [
                'required', 'string', 'max:191',  Rule::unique('roles')->where(function ($query) {
                    return $query->where('company_id', company_id());
                 })->ignore($id)
            ];

            $rules['description.' . str_replace("-", "_", app()->getLocale())]  = 'nullable|string|max:191';

        } else {
            $rules['name'] =
            [
                'required', 'string', 'max:191',  Rule::unique('roles')->where(function ($query) {
                    return $query->where('company_id', company_id());
                 })->ignore($id)
            ];

            $rules['description'] = 'nullable|string|max:191';
        }

        $rules = [
            'display_name' => 'required|string|max:191',
            'permissions' => 'required|exists:permissions,id'
        ];

        return $rules;
    }
}
