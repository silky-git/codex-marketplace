<?php

namespace Modules\Inventory\Jobs\Modifiers;

use App\Abstracts\Job;
use App\Models\Common\Item;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Interfaces\Job\ShouldUpdate;
use Modules\Inventory\Models\ItemModifier;
use Modules\Inventory\Models\ModifierModifiers;

class UpdateModifiersItem extends Job implements ShouldUpdate
{
    
    public function __construct(Item $model, $request)
    {
        $this->model = $model;
        $this->request = $request;
    }

    /**
     * Execute the job.
     *
     * @return Collection
     */
    public function handle()
    {
        $modifiers_items = collect();

        DB::transaction(function () use ($modifiers_items) {

            ItemModifier::where('item_id', $this->model->id)->delete();

            if ($this->request->has('modifiers_group_ids')) {

                $item_modifiers_group = $this->request->get('modifiers_group_ids');
                $modifiers = ModifierModifiers::whereIn('modifier_group_id', $item_modifiers_group)->get();
                
                foreach ($modifiers as $modifier) {
                    $item = ItemModifier::create([
                        'item_id'            =>  $this->model->id,
                        'modifier_id'        =>  $modifier->modifier_id,
                        'modifier_group_id'  =>  $modifier->modifier_group_id,
                        'company_id'         =>  company_id(),
                    ]);

                    $modifiers_items->push($item);
                }

                return collect($modifiers_items);
            }

        });
    }

}
