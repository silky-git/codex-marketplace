<?php

namespace Modules\Warehouse\Jobs\Fulfillments;

use App\Abstracts\Job;
use App\Interfaces\Job\ShouldCreate;
use Modules\Warehouse\Models\FulfillmentPackUnit;

class CreateFulfillmentPackUnit extends Job implements ShouldCreate
{
    public $name;
    public $uom;
    public $height;
    public $width;
    public $length;
    public $weight;
    public $is_fragile;
    public $is_packed;
    public $document_fulfillment_id;

    public function __construct(
        int $document_fulfillment_id,
        string $name,
        string $uom,
        int|float|null $height = null,
        int|float|null $width = null,
        int|float|null $length = null,
        int|float|null $weight = null,
        bool $is_fragile = false,
        bool $is_packed = false,
    ) {
        $this->document_fulfillment_id = $document_fulfillment_id;
        $this->name = $name;
        $this->uom = $uom;
        $this->height = $height;
        $this->width = $width;
        $this->length = $length;
        $this->weight = $weight;
        $this->is_fragile = $is_fragile;
        $this->is_packed = $is_packed;
    }

    public function handle(): FulfillmentPackUnit
    {
        $pack_unit =  FulfillmentPackUnit::create([
            'document_fulfillment_id' => $this->document_fulfillment_id,
            'uom' => $this->uom,
            'height' => $this->height,
            'width' => $this->width,
            'length' => $this->length,
            'weight' => $this->weight,
            'is_fragile' => $this->is_fragile,
            'is_packed' => $this->is_packed,
            'name' => $this->name,
        ]);

        return $pack_unit;
    }
}
