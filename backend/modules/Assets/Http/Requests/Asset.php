<?php

namespace Modules\Assets\Http\Requests;

use Illuminate\Validation\Rule;
use App\Models\Document\Document;
use App\Abstracts\Http\FormRequest;

class Asset extends FormRequest
{
    public function rules(): array
    {
        $rules = [];
        $attachment = 'nullable';

        if ($this->files->get('attachment')) {
            $attachment = 'mimes:' . config('filesystems.mimes') . '|between:0,' . config('filesystems.max_size') * 1024;
        }

        $rules = [
            'name'         => 'required|string',
            'attachment.*' => $attachment,
        ];

        $rules["bill_id"] = ["required", Rule::exists(Document::class, 'id')->where(function ($query) {
            $query->where('type', Document::BILL_TYPE)
                ->whereIn('status', ['received', 'partial', 'paid']);
        })];

        $rules["depreciation_method"] = ["required", Rule::in(["straight_line", "declining_balance", "units_of_production"])];

        $rules["period"] = ["required_if:depreciation_method,straight_line", "required_if:depreciation_method,declining_balance", "integer", "min:1"];
        $rules["period_duration"] = ["required_if:depreciation_method,straight_line", "required_if:depreciation_method,declining_balance"];
        $rules["depreciation_value"] = ["nullable", "required_if:depreciation_method,straight_line", "regex:/^(?=.*?[0-9])[0-9.,]+$/"];
        $rules["depreciation_end_date"] = ["required_if:depreciation_method,straight_line", "required_if:depreciation_method,declining_balance", "date"];
        $rules["salvage_value"] = ["required_if:depreciation_method,straight_line", "required_if:depreciation_method,declining_balance", "regex:/^(?=.*?[0-9])[0-9.,]+$/"];
        $rules["depreciation_percentage"] = ["nullable", "required_if:depreciation_method,declining_balance", "regex:/^(?=.*?[0-9])[0-9.,]+$/"];

        return $rules;
    }

    public function authorize(): bool
    {
        return true;
    }
}
