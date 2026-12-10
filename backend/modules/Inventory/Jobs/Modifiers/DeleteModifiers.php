<?php

namespace Modules\Inventory\Jobs\Modifiers;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldDelete;
use Modules\Inventory\Models\DocumentItem;
use Modules\Inventory\Models\ItemModifier;


class DeleteModifiers extends Job implements ShouldDelete
{
    public function handle(): bool
    {
        $this->authorize();

        \DB::transaction(function () {
            $this->model->delete();
        });

        return true;
    }



    /**
     * Determine if this action is applicable.
     *
     * @return void
     */
    public function authorize()
    {
        $item_modifier = ItemModifier::where('modifier_id', $this->model->id)->pluck("item_id");

        if ($item_modifier->count() > 0 && DocumentItem::whereIn('item_id', $item_modifier)->count() > 0) {

            $relationships = [trans_choice("general.items", 2),trans("inventory::general.modifiers-group")];
            $message = trans('messages.warning.deleted', ['name' => $this->model->name, 'text' => implode(', ', $relationships)]);

            throw new \Exception($message);
        }
    }

    public function getRelationships()
    {
        $rels = [];

        return $this->countRelationships($this->model, $rels);
    }
}
