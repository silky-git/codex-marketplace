<?php

namespace Modules\Warehouse\Traits;

use App\Models\Common\Media;
use App\Traits\Uploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Picqer\Barcode\BarcodeGeneratorPNG;

trait Barcode
{
    use Uploads;

    public function setBarcode($item, $code, $name)
    {
        if ($code == false) {
            return;
        }

        $color = [0, 0, 0]; //black

        $generator = new BarcodeGeneratorPNG();

        $content = $generator->getBarcode($code, $generator::TYPE_CODE_39, 1.8, 30, $color);

        $filename = $item->code . '.png';

        $media = Media::where('directory', $this->getMediaFolder($name))
            ->where('filename', 'like', $item->code . '%')
            ->get()
            ->last();

        if ($media) {
            if (str_ends_with($media->filename, $item->code)) {
                $filename = $media->filename . '_1.png';
            } else {
                $update_count = str_replace($item->code . '_', '', $media->filename);
                $update_count++;
                $filename = $item->code . '_' . $update_count . '.png';
            }
        }

        $path = $this->getMediaFolder($name) . '/' . $filename;

        Storage::disk(config('mediable.default_disk'))->put($path, $content);

        $import_media = $this->importMedia($filename, $name);

        $item->attachMedia($import_media, Str::snake($name . '.code'));

        return $filename;
    }

    protected function getBarcode($item, $name)
    {
        if (!$item->hasMedia($name . '.code')) {
            return false;
        }

        return $item->getMedia($name . '.code')->last();
    }
}
