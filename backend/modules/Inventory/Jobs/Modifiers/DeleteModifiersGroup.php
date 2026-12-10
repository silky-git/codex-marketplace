<?php

namespace Modules\Inventory\Jobs\Modifiers;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldDelete;
use App\Models\Document\DocumentItem;
use Modules\Inventory\Models\ItemModifier;


class DeleteModifiersGroup extends Job implements ShouldDelete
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
        #Todo added releations
        $item_modifier = ItemModifier::where('modifier_group_id', $this->model->id)->pluck("item_id");
        if ($item_modifier->count() > 0 && DocumentItem::whereIn('item_id', $item_modifier)->count() > 0) {

            $relationships = [trans_choice("general.items", 2)];
            $message = trans('messages.warning.deleted', ['name' => $this->model->name, 'text' => implode(', ', $relationships)]);

            throw new \Exception($message);
        }
    }

    public function getRelationships()
    {
        $rels = [];

        return $this->pluckRelationships($this->model, $rels);
    }
}
