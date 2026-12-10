<?php

namespace Modules\Inventory\Exports\Items\Sheets;

use App\Abstracts\Export;
use App\Models\Common\Item as Model;

class Items extends Export
{
    public $row_number = 0;
    public function collection()
    {
        $model = Model::with('category')->usingSearchString(request('search'));

        if (!empty($this->ids)) {
            $model->whereIn('id', (array) $this->ids);
        }

        return $model->cursor();
    }

    public function map($model): array
    {
        $model->category_name = $model->category->name;
        $model->image = $model->img;

        return parent::map($model);
    }

    public function fields(): array
    {
        return [
            'name',
            'description',
            'sale_price',
            'purchase_price',
            'category_name',
            'enabled',
            'image'
        ];
    }

    // public function drawings()
    // {
    //     $drawings = [];

    //     // dd($this->collection()->first()->getMedia('picture')->last());

    //     foreach ($this->collection() as $model) {
    //         if (!$model->hasMedia('picture')) {
    //             continue;
    //         }

    //         $drawing = new Drawing();
    //         $drawing->setName($model->name);
    //         $drawing->setDescription($model->name);
    //         // $drawing->setPath($model->getMedia('picture')->last());
    //         $drawing->setPath($model->getMedia('picture')->getPath());
    //         $drawing->setHeight(90);
    //         $drawing->setCoordinates('G' . $this->row_number);

    //         $drawings[] = $drawing;

    //         $this->row_number++;
    //     }

    //     return $drawings;
    // }
}
