<?php

namespace App\Http\Requests\Common;

use App\Abstracts\Http\FormRequest;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ContactApi extends FormRequest
{

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $company_id = (int) user()->companies()->first()->id;

        $data = $this->all();
        $data = array_map(function ($item) use ($company_id) {
            $item['company_id'] = $company_id;
            $item['type'] = 'customer';
            $item['sync_at'] = Carbon::now()->format('Y-m-d H:i:s');
            return $item;
        }, $data);

        $this->replace($data);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $type = $this->request->get('type', 'customer');

        if (empty(config('type.contact.' . $type))) {
            $type = null;
        }

        $rules = [
            '*.name'          => 'required',
            '*.email'         => 'required|email|unique:contacts,email,NULL,id,company_id,' . $this->input('*.company_id')[0] . ',type,' . $this->input('*.type')[0] . ',deleted_at,NULL',
            '*.user_id'       => 'integer|nullable',
            '*.currency_code' => 'required|string|currency',
            '*.enabled'       => 'boolean',
            '*.logo'          => 'nullable|mimes:' . config('filesystems.mimes') . '|between:0,' . config('filesystems.max_size') * 1024 . '|dimensions:max_width=' . config('filesystems.max_width') . ',max_height=' . config('filesystems.max_height'),
            '*.company_id'    => 'required',
        ];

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
            '*.logo.dimensions' => $logo_dimensions,
        ];
    }
}
