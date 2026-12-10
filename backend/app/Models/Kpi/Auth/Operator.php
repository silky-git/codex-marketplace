<?php

namespace App\Models\Kpi\Auth;

use App\Traits\Media;
use App\Traits\Users;
use App\Traits\Owners;
use App\Traits\Sources;
use App\Traits\Tenants;
use App\Utilities\Date;
use App\Notifications\Auth\Reset;
use Akaunting\Sortable\Traits\Sortable;
use App\Models\Kpi\Auth\OperatorCompany;
use Illuminate\Notifications\Notifiable;
use Laratrust\Traits\LaratrustUserTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Lorisleiva\LaravelSearchString\Concerns\SearchString;
use Laravel\Passport\HasApiTokens;
use App\Models\Kpi\Auth\OperatorRole;
use App\Models\Kpi\Auth\OperatorPermission;


class Operator extends Authenticatable implements HasLocalePreference
{
    use HasFactory, LaratrustUserTrait , HasApiTokens, Media, Notifiable, Owners, SearchString, SoftDeletes, Sortable, Sources, Users;

    protected $table = 'operator_users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name', 'username', 'email', 'password', 'locale', 'enabled', 'operator_role_id', 'landing_page'];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'enabled' => 'boolean',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = ['password', 'remember_token'];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['last_logged_in_at', 'created_at', 'updated_at', 'deleted_at'];

    /**
     * Sortable columns.
     *
     * @var array
     */
    public $sortable = ['name', 'email', 'enabled'];

    public static function boot()
    {
        parent::boot();
    }

    // public function roles()
    // {
    //     return $this->belongsToMany('App\Models\Auth\Role', 'App\Models\Auth\AdminRole');
    // }
    public function role()
    {
        return $this->belongsTo(OperatorRole::class, 'operator_role_id');
    }



    /**
     * Always capitalize the name when we retrieve it
     */
    public function getNameAttribute($value)
    {
        if (empty($value)) {
            return trans('general.na');
        }
        return ucfirst($value);
    }

    /**
     * Always return a valid picture when we retrieve it
     */
    public function getPictureAttribute($value)
    {
        // Check if we should use gravatar
        if (setting('default.use_gravatar', '0') == '1') {
            try {
                // Check for gravatar
                $url = 'https://www.gravatar.com/avatar/' . md5(strtolower($this->getAttribute('email'))) . '?size=90&d=404';

                $client = new \GuzzleHttp\Client(['verify' => false]);

                $client->request('GET', $url)->getBody()->getContents();

                $value = $url;
            } catch (\GuzzleHttp\Exception\RequestException $e) {
                // 404 Not Found
            }
        }

        if (!empty($value)) {
            return $value;
        } elseif (!$this->hasMedia('picture')) {
            return false;
        }

        return $this->getMedia('picture')->last();
    }

    /**
     * Always return a valid picture when we retrieve it
     */
    public function getLastLoggedAttribute($value)
    {

        if (!empty($value)) {
            return Date::parse($value)->diffForHumans();
        } else {
            return trans('auth.never');
        }
    }

    /**
     * Always capitalize the name when we save it to the database
     */
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucfirst($value);
    }

    /**
     * Always hash the password when we save it to the database
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }

    /**
     * Send reset link to user via email
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new Reset($token));
    }

    /**
     * Scope to get all rows filtered, sorted and paginated.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param $sort
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCollect($query, $sort = 'name')
    {
        $request = request();

        $search = $request->get('search');
        $limit = (int) $request->get('limit', setting('default.list_limit', '25'));

        return $query->usingSearchString($search)->sortable($sort)->paginate($limit);
    }

    /**
     * Scope to only include active users.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeEnabled($query)
    {
        return $query->where('enabled', 1);
    }



    public function scopeSource($query, $source)
    {
        return $query->where($this->qualifyColumn('created_from'), $source);
    }


    public function ownerKey($owner)
    {
        if ($this->isNotOwnable()) {
            return 0;
        }

        return $this->created_by;
    }

    /**
     * Get the user's preferred locale.
     *
     * @return string
     */
    public function preferredLocale()
    {
        return $this->locale;
    }

    /**
     * Get the line actions.
     *
     * @return array
     */
    public function getLineActionsAttribute()
    {
        $actions = [];

        if (auth()->guard('operator')->user()->id == $this->id) {
            return $actions;
        }

        $actions[] = [
            'title' => trans('general.edit'),
            'icon' => 'edit',
            'url' => route('users.edit', $this->id),
            'permission' => 'update-auth-users',
        ];

        if ($this->hasPendingInvitation()) {
            $actions[] = [
                'title' => trans('general.resend') . ' ' . trans_choice('general.invitations', 1),
                'icon' => 'replay',
                'url' => route('users.invite', $this->id),
                'permission' => 'update-auth-users',
            ];
        }

        $actions[] = [
            'type' => 'delete',
            'icon' => 'delete',
            'route' => 'users.destroy',
            'permission' => 'delete-auth-users',
            'model' => $this,
        ];

        return $actions;
    }

    public function companies()
    {
        //return $this->belongsToMany('App\Models\Common\Company', OperatorCompany::class);
        return $this->belongsToMany(\App\Models\Common\Company::class,'operator_companies','operator_id','company_id');
    }

    public function settings()
    {
        return $this->hasMany('App\Models\Kpi\Setting\Setting', 'operator_user_id', 'id');
    }

    public function hasPermission($permission, $team = null): bool
    {
        // Explicit override of Laratrust permission resolution

        if (!$this->enabled) {
            return false;
        }

        // Super Admin bypass
        if ($this->role && $this->role->name === 'super_admin') {
            return true;
        }

        $role = $this->role;

        if (!$role) {
            return false;
        }

        // Lazy-load protection
        if (!$role->relationLoaded('permissions')) {
            $role->load('permissions');
        }

        return $role->permissions
            ->pluck('name')
            ->contains($permission);
    }





}
