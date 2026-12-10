<?php

namespace Modules\CreditDebitNotes\Http\Controllers\Api\Hub\V2\Settings;

use App\Abstracts\Http\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CreditNote extends Controller
{
    protected string $prefix = 'credit-debit-notes.credit_note';

    public function show(): JsonResponse
    {
        $settings = [
            'number_prefix' => setting($this->prefix . '.number_prefix'),
            'number_digit'  => setting($this->prefix . '.number_digit'),
            'next_number'   => setting($this->prefix . '.number_next'),
            'template'      => setting($this->prefix . '.template', 'default'),
            'color'         => setting($this->prefix . '.color', 'purple-500'),
            'title'         => setting($this->prefix . '.title', trans('credit-debit-notes::general.credit_notes')),
            'subheading'    => setting($this->prefix . '.subheading'),
            'notes'         => setting($this->prefix . '.notes'),
            'footer'        => setting($this->prefix . '.footer'),
        ];

        return $this->successResponses([
            'settings' => $settings
        ], 'Credit Note settings retrieved successfully.');
    }

    public function update(Request $request): JsonResponse
    {
        $inputs = $request->except(['company_id', '_token', '_method', '_prefix']);

        foreach ($inputs as $key => $value) {
            $dbKey = ($key === 'next_number') ? 'number_next' : $key;

            setting([$this->prefix . '.' . $dbKey => $value]);
        }

        setting()->save();

        return $this->successResponses(
            $this->getFreshSettings(),
            trans('messages.success.updated', ['type' => trans_choice('credit-debit-notes::general.credit_notes', 1)])
        );
    }

    protected function getFreshSettings(): array
    {
        return [
            'number_prefix' => setting($this->prefix . '.number_prefix'),
            'number_digit'  => setting($this->prefix . '.number_digit'),
            'next_number'   => setting($this->prefix . '.number_next'),
            'template'      => setting($this->prefix . '.template'),
            'color'         => setting($this->prefix . '.color'),
            'title'         => setting($this->prefix . '.title'),
            'subheading'    => setting($this->prefix . '.subheading'),
            'notes'         => setting($this->prefix . '.notes'),
            'footer'        => setting($this->prefix . '.footer'),
        ];
    }
}
