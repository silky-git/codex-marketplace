<?php

namespace App\Models\Auth;

use Akaunting\Sortable\Traits\Sortable;
use App\Traits\HasTranslations;
use App\Traits\Tenants;
use Bkwld\Cloner\Cloneable;
use Laratrust\Models\LaratrustRole;
use Laratrust\Traits\LaratrustRoleTrait;
use Lorisleiva\LaravelSearchString\Concerns\SearchString;
use OwenIt\Auditing\Auditable as AuditingAuditable;
use OwenIt\Auditing\Contracts\Auditable;

class Role extends LaratrustRole implements Auditable
{
    use Cloneable, LaratrustRoleTrait, SearchString, Sortable, Tenants, HasTranslations, AuditingAuditable;

    protected $table = 'roles';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name', 'display_name', 'description', 'created_from', 'created_by', 'company_id'];

    /**
     * Clonable relationships.
     *
     * @var array
     */
    public $cloneable_relations = ['permissions'];

    public $translatable = ['name', 'description'];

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
            'url' => route('roles.edit', $this->id),
            'permission' => 'update-auth-roles',
        ];

        $actions[] = [
            'type' => 'delete',
            'icon' => 'delete',
            'route' => 'roles.destroy',
            'permission' => 'delete-auth-roles',
            'model' => $this,
        ];

        return $actions;
    }

    /**
     * Scope to get all rows filtered, sorted and paginated.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param $sort
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCollect($query, $sort = 'display_name')
    {
        $request = request();

        $search = $request->get('search');
        $limit = (int) $request->get('limit', setting('default.list_limit', '25'));

        return $query->usingSearchString($search)->sortable($sort)->paginate($limit);
    }

    /**
     * @inheritDoc
     *
     * @param  Document $src
     * @param  boolean $child
     */
    public function onCloning($src, $child = null)
    {
        $this->name = $src->name . '-' . Role::max('id') + 1;
    }

    public function users() {
        return $this->belongsToMany(User::class, 'user_roles');
    }
}
