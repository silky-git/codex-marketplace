<?php

namespace App\Jobs\Setting;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Models\Setting\Category;

class CreateCategory extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): Category
    {
        \DB::transaction(function () {
            $this->model = Category::create($this->request->all());
            
            // Upload picture
            if ($this->request->file('picture')) {
                $media = $this->getMedia($this->request->file('picture'), 'category');

                $this->model->attachMedia($media, 'picture');
            }
        });

        return $this->model;
    }
}
