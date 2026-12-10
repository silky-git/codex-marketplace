<?php

namespace Modules\CompositeItems\Jobs;

use App\Abstracts\Job;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Interfaces\Job\ShouldCreate;
use Modules\Inventory\Models\ItemModifier;
use Modules\Inventory\Models\ModifierModifiers;

class CreateModifiersItem extends Job implements ShouldCreate
{

    protected $type = 'composite-items';
    public function __construct($request, $model)
    {
        $this->request = $request;
        $this->model = $model;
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

            $item_modifiers_group = $this->request->get('modifiers_group_ids');
            $modifiers = ModifierModifiers::whereIn('modifier_group_id', $item_modifiers_group)->get();

            foreach ($modifiers as $modifier) {
                $item = ItemModifier::create([
                    'item_id'            =>  $this->model->id,
                    'modifier_id'        =>  $modifier->modifier_id,
                    'modifier_group_id'  =>  $modifier->modifier_group_id,
                    'company_id'         =>  company_id(),
                    'type' => $this->type,
                    "composite_item_id" => $this->model->id,
                ]);

                $modifiers_items->push($item);
            }
        });

        return $modifiers_items;
    }

}
