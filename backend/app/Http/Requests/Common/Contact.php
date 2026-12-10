<?php

namespace App\Http\Requests\Common;

use App\Abstracts\Http\FormRequest;
use Illuminate\Support\Str;

class Contact extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $email = '';
        $logo = 'nullable';

        $type = $this->request->get('type', 'customer');

        $requestData = $this->all();
        $requestData['enabled'] = (isset($requestData['enabled'])) ? $requestData['enabled'] : 1;

        $this->replace($requestData);


        if (empty(config('type.contact.' . $type))) {
            $type = null;
        }

        $company_id = (int) $this->request->get('company_id');

        // Check if store or update
        if (in_array($this->method(), ['PUT', 'PATCH'])) {
            $model = $this->isApi() ? 'contact' : $type;

            $id = is_numeric($this->$model) ? $this->$model : $this->$model->getAttribute('id');
        } else {
            $id = null;
        }


        $email = 'nullable|email|unique:contacts,NULL,'
            . $id . ',id'
            . ',company_id,' . $company_id
            . ',type,' . $type
            . ',deleted_at,NULL';

        if (isset($model) && $this->$model->user_id) {
            $email .= '|unique:users,NULL,' . $this->$model->user_id . ',id,deleted_at,NULL';
        }
        // }

        if ($this->files->get('logo')) {
            $logo = 'mimes:' . config('filesystems.mimes')
                . '|between:0,' . config('filesystems.max_size') * 1024
                . '|dimensions:max_width=' . config('filesystems.max_width') . ',max_height=' . config('filesystems.max_height');
        }

        $rules =  [
            'type'          => 'required|string',
            'email'         => $email,
            'user_id'       => 'integer|nullable',
            'phone'         =>  'nullable',
            'enabled'       => 'integer|boolean',
            'logo'          => $logo,
        ];

        if (gettype($this->name) == 'array') {
            $rules['name.' . str_replace("-", "_", app()->getLocale())] = 'required';
        } else {
            $rules['name'] = 'required';
        }

        return $rules;
    }

    public function messages()
    {
        $logo_dimensions = trans('validation.custom.invalid_dimension', [
            'attribute'     => Str::lower(trans_choice('general.pictures', 1)),
            'width'         => config('filesystems.max_width'),
            'height'        => config('filesystems.max_height'),
        ]);

        return [
            'logo.dimensions' => $logo_dimensions,
        ];
    }
}
