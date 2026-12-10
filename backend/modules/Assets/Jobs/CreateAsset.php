<?php

namespace Modules\Assets\Jobs;

use App\Abstracts\Job;
use Modules\Assets\Models\Asset;

class CreateAsset extends Job
{
    protected $asset;

    protected $request;

    public function __construct($request)
    {
        $this->request = $this->getRequestInstance($request);
    }

    public function handle(): Asset
    {
        \DB::transaction(function () {
            $this->asset = Asset::create($this->request->all());

            // Upload attachment
            if ($this->request->file('attachment')) {
                foreach ($this->request->file('attachment') as $attachment) {
                    $media = $this->getMedia($attachment, 'assets');

                    $this->asset->attachMedia($media, 'attachment');
                }
            }
        });

        return $this->asset;
    }
}
