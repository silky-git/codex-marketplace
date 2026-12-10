<?php

namespace Modules\Assets\Http\Requests;

use App\Abstracts\Http\FormRequest;
use Modules\Assets\Models\Allotment as Model;

class Allotment extends FormRequest
{
    public function rules(): array
    {
        return [
            'asset_id'            => 'required',
            'employee_contact_id' => 'required',
            'given_date'          => [
                'required',
                'date_format:Y-m-d',
                $this->input('return_date') ? 'before_or_equal:return_date' : '',
                function ($attribute, $value, $fail) {
                    $this->validateGivenDateAgainstExistingAllotments($value, $fail);
                },
            ],
            'return_date'         => 'nullable|date_format:Y-m-d|after_or_equal:given_date',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    private function validateGivenDateAgainstExistingAllotments($given_date, $fail_callback)
    {
        $existing = Model::where('asset_id', $this->get('asset_id'))
            ->when($this->route('allotment'), function ($query, $allotment) {
                return $query->where('id', '<>', $allotment->id);
            })
            ->where(function ($query) use ($given_date) {
                $query
                    ->where([
                        ['given_date', '<=', $given_date],
                        ['return_date', '>', $given_date],
                    ])
                    ->orWhereNull('return_date');
            })
            ->orderBy('given_date')
            ->with('asset:id,name')
            ->first();

        if ($existing) {
            $fail_callback(trans('assets::validation.already_allotted', ['asset' => $existing->asset->name, 'employee' => $existing->employee_name]));
        }
    }
}
