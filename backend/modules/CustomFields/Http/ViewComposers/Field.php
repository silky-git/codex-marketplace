<?php

namespace Modules\CustomFields\Http\ViewComposers;

use Illuminate\Support\Str;
use Illuminate\View\View;
use Modules\CustomFields\Events\LocationCodeReplacing;
use Modules\CustomFields\Traits\CustomFields;
use Modules\CustomFields\Traits\Permissions;

class Field
{
    use CustomFields, Permissions;

    /**
     * Bind data to the view.
     *
     * @param  View  $view
     * @return void
     */
    public function compose(View $view)
    {
        if ($this->canCompose()) {
            return;
        }

        $request = request();

        $code = $request->segment(2) . '.' . $request->segment(3);

        $code_replaced = event(new LocationCodeReplacing($code, $view), [], true);

        if (!empty($code_replaced)) {
            $code = $code_replaced;
        }

        $fields = $this->getFieldsByLocation($code);

        if ($fields->isEmpty()) {
            return;
        }

        foreach ($fields as $field) {
            $attributes = $this->getInputAttributes($field);

            $values = $this->getInputValues($field, $request);

            $options = $field->fieldTypeOption->pluck('value', 'id')->toArray();

            if ($field->fieldLocation->sort_order == 'item_custom_fields') {
                $attributes = $this->getInputAttributesForItems($field);

                $values = $this->getInputValuesForItems($field, $request);

                $view->getFactory()->startPush('scripts', view('custom-fields::partials.script', compact('field', 'values')));

                $values = null;
            }

            $label = mb_convert_case($field->name, MB_CASE_TITLE, "UTF-8");

            $component_name = Str::ucfirst($field->type->type);

            $component = "App\View\Components\Form\Group\\$component_name";

            $component = new $component(name:$field->code, label:$label, value:$values, formGroupClass:$field->class, options:$options, selected:$values, checked:$values, required:$attributes['required']);

            $component->withAttributes($attributes);

            $key = $component->data();

            $content = $component->render()->with($key);

            $section = $this->getSection($view, $field);

            $view->getFactory()->startPush($section, $content);
        }
    }
}
