<?php

namespace App\Models\Subscriptions;


use App\Abstracts\Model;
use App\Traits\HasTranslations;
use App\Models\Subscriptions\CompanySubscription;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPlan extends Model
{
    use HasFactory, HasTranslations, SoftDeletes;

    public $translatable = ['name'];

    protected $fillable = ["name", "features", "enabled", "price", "duration", "duration"];

    protected $attributes = [
        'price' => 0,
    ];

    protected $casts = [
        'name' => 'array',
    ];

    public function company_subscriptions()
    {
        return $this->hasMany(CompanySubscription::class, 'plan_id');
    }

    /**
     * Scope to only include freemium trail package models.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeTrail($query)
    {
        return $query->where("is_trial", 1);
    }


    /**
     * Get the line actions.
     *
     * @return array
     */
    public function getLineActionsAttribute()
    {
        $actions = [];

        $actions[] = [
            'title' => trans('general.edit'),
            'icon' => 'edit',
            'url' => route('plans.edit', $this->id),
            'permission' => 'update-settings-currencies',
        ];

        $actions[] = [
            'type' => 'delete',
            'icon' => 'delete',
            'route' => 'plans.destroy',
            'model' => $this,
        ];

        return $actions;
    }
}
