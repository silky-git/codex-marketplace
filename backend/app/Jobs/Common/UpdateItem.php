<?php

namespace App\Jobs\Common;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldUpdate;
use App\Jobs\Common\CreateItemTaxes;
use App\Models\Common\Item;

class UpdateItem extends Job implements ShouldUpdate
{
    public function handle(): Item
    {
        \DB::transaction(function () {
            $this->model->update($this->request->all());

            // Upload picture
            if ($this->request->file('picture')) {
                $media = $this->getMedia($this->request->file('picture'), 'items');

                $this->model->attachMedia($media, 'picture');
            }

            // Upload multiple picture

            if ($this->request->hasFile('images')) {
                foreach ($this->request->file('images') as $image) {
                    $media = $this->getMedia($image, 'items');

                    $this->model->attachMedia($media, 'images');
                }
            }

            if($this->model->created_from != 'salla::ui'){

                $this->deleteRelationships($this->model, ['taxes']);

                $this->dispatch(new CreateItemTaxes($this->model, $this->request));
            }
        });

        return $this->model;
    }
}
