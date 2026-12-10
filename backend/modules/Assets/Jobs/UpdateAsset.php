<?php

namespace Modules\Assets\Jobs;

use App\Abstracts\Job;
use Modules\Assets\Models\Asset;

class UpdateAsset extends Job
{
    protected $asset;

    protected $request;

    public function __construct(Asset $asset, $request)
    {
        $this->asset = $asset;
        $this->request = $this->getRequestInstance($request);
    }

    public function handle(): Asset
    {
        \DB::transaction(function () {
            // Upload attachment
            if ($this->request->file('attachment')) {
                $this->deleteMediaModel($this->asset, 'attachment', $this->request);

                foreach ($this->request->file('attachment') as $attachment) {
                    $media = $this->getMedia($attachment, 'assets');

                    $this->asset->attachMedia($media, 'attachment');
                }
            } elseif (!$this->request->file('attachment') && $this->asset->attachment) {
                $this->deleteMediaModel($this->asset, 'attachment', $this->request);
            }

            $this->asset->update($this->request->all());
        });

        return $this->asset;
    }
}
