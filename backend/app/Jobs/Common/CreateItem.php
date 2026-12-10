<?php

namespace App\Jobs\Common;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Jobs\Common\CreateItemTaxes;
use App\Models\Common\Item;
use Modules\Marketplace\Models\ProductAlternative;

class CreateItem extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): Item
    {
        \DB::transaction(function () {

            $newItemRequest = $this->request->all();
            if(isset($this->request->batch_number) && $this->request->category_has_batches){
                $newItemRequest['sale_price'] = null;
                $newItemRequest['purchase_price'] = null;
            }



            $this->model = Item::create($newItemRequest);

            // Upload picture for single
            if ($this->request->file('picture')) {
                $media = $this->getMedia($this->request->file('picture'), 'items');

                $this->model->attachMedia($media, 'picture');
            }

            // Upload picture for multiple
            if ($this->request->hasFile('images')) {
                foreach ($this->request->file('images') as $image) {
                    $media = $this->getMedia($image, 'items');
                    $this->model->attachMedia($media, 'images');
                }
            }

            if ($this->request->alternative_items){
                foreach ($this->request->alternative_items as $single_item)
                ProductAlternative::create([
                    'company_id'        =>  company_id(),
                    'item_id'        =>  $this->model->id,
                    'alternative_id'        =>  $single_item,
                ]);
            }

            $this->dispatch(new CreateItemTaxes($this->model, $this->request));
        });

        return $this->model;
    }
}
