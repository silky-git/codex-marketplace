<?php

namespace Modules\Inventory\Jobs\Warehouses;

use App\Abstracts\Job;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Jobs\Common\IndexDataInElasticsearchEngine;
use Modules\Inventory\Models\Warehouse;

class CreateWarehouse extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): Warehouse
    {
        \DB::transaction(function () {
            $this->model = Warehouse::create($this->request->all());

            // Set default warehouse
            if ($this->request['default_warehouse']) {
                setting()->set('inventory.default_warehouse', $this->model->id);
                setting()->save();
            }

            // Set spoilage warehouse
            if ($this->request['spoilage_warehouse']) {
                setting()->set('inventory.spoilage_warehouse', $this->model->id);
                setting()->save();
            }

            if ($this->request->has('users')) {
                $this->model->users()->attach($this->request->get('users'),['company_id' => company_id()]);
            } elseif(!app()->runningInConsole()) {
                if (isset(auth()->user()->id)){
                    $this->model->users()->attach([auth()->user()->id],['company_id' => company_id()]);
                }
            }
        });

        // index the warehouse in elasticsearch engine
        if (env('ELASTICSEARCH_Enabled', false)) {
            $content = $this->model->name . ' ' . $this->model->phone . ' ' . $this->model->email;
            $params = [
                'index' => $this->model->company_id,
                'body' => [
                    'id' => $this->model->id,
                    'title' => $this->model->name,
                    'module' => 'warehouse',
                    'content' => $content,
                ]
            ];
            $this->dispatch(new IndexDataInElasticsearchEngine($params));
        }

        return $this->model;
    }
}
