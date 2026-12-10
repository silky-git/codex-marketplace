<?php

namespace Modules\Inventory\Jobs\Bundles;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Interfaces\Job\ShouldDelete;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Models\Bundle;


class DeleteBundle extends Job implements ShouldDelete
{
    public function handle(): bool
    {
        $this->authorize();

        DB::transaction(function () {
            $this->model->bundleItems()->delete();
            $this->model->delete();
        });

        return true;
    }

    /**
     * Determine if this action is applicable.
     *
     * @return void
     */
    public function authorize()
    {
        #Todo added releations
        if ($relationships = $this->getRelationships()) {
            $message = trans('messages.warning.deleted', ['name' => $this->model->name, 'text' => implode(', ', $relationships)]);

            throw new \Exception($message);
        }
    }

    public function getRelationships()
    {
        $rels = [];

        return $this->countRelationships($this->model, $rels);
    }
}