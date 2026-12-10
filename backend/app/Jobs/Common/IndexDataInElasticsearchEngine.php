<?php

namespace App\Jobs\Common;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use Illuminate\Support\Facades\App;

class IndexDataInElasticsearchEngine extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle()
    {
        if (env('ELASTICSEARCH_Enabled', false)) {
            $client = App::make('elasticsearch');
            $client->index($this->request->all());
            return $client;
        }
    }
}
