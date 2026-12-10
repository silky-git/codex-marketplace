<?php

namespace App\Models\Subscriptions;

use App\Abstracts\Model;
use App\Models\Common\Company;
use App\Models\ExtraSubscription;
use App\Models\Subscriptions\SubscriptionPlan;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CompanySubscription extends Model
{

    protected $fillable = ["company_id", "plan_id", "features", "start_date", "end_date", "enabled"];

    protected $appends = ["is_valid"];

    use HasFactory;

    /**
     * The relations to eager load on every query.
     *
     * @var array
     */

    /*
    * get active subscription plan for company
    */
    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, "plan_id");
    }

    /*
    * get active subscription plan for company
    */
    public function company()
    {
        return $this->belongsTo(Company::class, "company_id");
    }


    /*
    * Get if the subscription is valid from the end date
    *
    */
    public function GetisValidAttribute()
    {
        return $this->end_date >= now() && $this->enabled;
    }

    /*
    * Scope to only include companies of a given enabled value.
    *
    * @param \Illuminate\Database\Eloquent\Builder $query
    * @param mixed $value
    * @return \Illuminate\Database\Eloquent\Builder
    */
    public function scopeEnabled($query, $value = 1)
    {
        return $query->where('enabled', $value);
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
            'title' => "Add Extra Subscription",
            'icon' => 'add',
            'url' => route('plans.edit', $this->id),
            'permission' => 'update-settings-currencies',
        ];


        //disable subscription action
        if ($this->enabled) {
            $actions[] = [
                'title' => "Disable Subscription",
                'icon' => 'close',
                'url' => route('plans.edit', $this->id),
                'permission' => 'update-settings-currencies',
            ];
        } else {
            $actions[] = [
                'title' => "Enable Subscription",
                'icon' => 'check',
                'url' => route('plans.edit', $this->id),
                'permission' => 'update-settings-currencies',
            ];
        }

        return $actions;
    }
}
