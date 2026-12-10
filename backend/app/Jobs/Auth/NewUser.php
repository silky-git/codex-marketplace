<?php

namespace App\Jobs\Auth;

use App\Abstracts\Job;
use App\Events\Auth\NewUserCreate;
use App\Interfaces\Job\HasOwner;
use App\Interfaces\Job\HasSource;
use App\Interfaces\Job\ShouldCreate;
use App\Events\Auth\UserCreated;
use App\Events\Auth\UserCreating;
use App\Models\Auth\User;
use Illuminate\Support\Facades\Artisan;

class NewUser extends Job implements HasOwner, HasSource, ShouldCreate
{
    public function handle(): User
    {
        event(new UserCreating($this->request));

        \DB::transaction(function () {
            $this->model = User::create($this->request->input());

            // Upload picture
            if ($this->request->file('picture')) {
                $media = $this->getMedia($this->request->file('picture'), 'users');

                $this->model->attachMedia($media, 'picture');
            }

            if ($this->request->has('dashboards')) {
                $this->model->dashboards()->attach($this->request->get('dashboards'));
            }

            if ($this->request->has('permissions')) {
                $this->model->permissions()->attach($this->request->get('permissions'));
            }

            if ($this->request->has('roles')) {
                $this->model->roles()->attach($this->request->get('roles'));
            }

            $this->model->companies()->attach($this->request->get('companies'));

            if (empty($this->model->companies)) {
                return;
            }

            foreach ($this->model->companies as $company) {
                Artisan::call('user:seed', [
                    'user' => $this->model->id,
                    'company' => $company->id,
                ]);
            }
        });

        event(new UserCreated($this->model, $this->request));
        event(new NewUserCreate($this->model));

        return $this->model;
    }
}
