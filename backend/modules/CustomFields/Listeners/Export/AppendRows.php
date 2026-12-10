<?php

namespace Modules\CustomFields\Listeners\Export;

use App\Events\Export\RowsPreparing;
use Modules\CustomFields\Traits\CustomFields;

class AppendRows
{
    use CustomFields;

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(RowsPreparing $event)
    {
        $fields = $this->getExportableFields($event);

        if ($fields->isEmpty()) {
            return;
        }

        $export_fields = collect($event->class->fields);

        foreach ($fields as $field) {
            if (!$export_fields->contains($field->code)) {
                $event->class->fields[] = $field->code;
            }
        }

        foreach ($event->rows as $row) {
            foreach ($fields as $field) {
                $field_code = $field->code;

                $row->$field_code = $this->getFieldValueByModel($field, $row);
            }
        }
    }
}
