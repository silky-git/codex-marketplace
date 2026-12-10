<?php

namespace Modules\Marketplace\Models;

use App\Abstracts\Model;
use App\Models\Common\Contact;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;

class CustomerGroup extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Marketplace\Database\Factories\CustomerGroup::new();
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
            'type' => 'edit',
            'title' => trans('general.edit'),
            'icon' => 'edit',
            'url' => route('marketplace.customer-group.edit', $this->id),

        ];
        $actions[] = [
            'type' => 'delete',
            'title' => trans('general.delete'),
            'icon' => 'delete',
            'route' =>   route('marketplace.customer-group.destroy', $this->id),
            'model' => $this,
        ];
        return $actions;
    }

    public function customers(){
        return $this->hasMany(Contact::class,'customer_group_id');
    }

}
