<?php

namespace Modules\CostCenters\Models;

use App\Abstracts\Model;
use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CostCenter extends Model
{
    use HasFactory, HasTranslations;

    protected $table = "cost_centers_accounts";

    protected $fillable = [
        "company_id",
        'name',
        'description',
        "code",
        'parent_id',
        'enabled',
    ];

    public $translatable = ['name', "description"];


    public function parent()
    {
        return $this->hasMany(CostCenter::class, "id", "parent_id");
    }


    public function  children()
    {
        return $this->hasMany(CostCenter::class, "parent_id")->with('parent');
    }


    /**
     * Scope gets only parent cost centers.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeIsNotSubCostCenter($query)
    {
        return $query->where('parent_id', 0);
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
            'url' => route('cost-centers.cost-centers.edit', $this->id),
            'permission' => 'update-cost-centers-main',
        ];

        // $actions[] = [
        //     'title' => trans('general.duplicate'),
        //     'icon' => 'file_copy',
        //     'url' => route('cost-centers.cost-centers.duplicate', $this->id),
        //     'permission' => 'create-cost-centers-main',
        // ];

        $actions[] = [
            'type' => 'delete',
            'title' => trans_choice('double-entry::general.chart_of_accounts', 1),
            'icon' => 'delete',
            'route' => 'cost-centers.cost-centers.destroy',
            'permission' => 'delete-cost-centers-main',
            'model' => $this,
            'model-name' => 'trans_name',
        ];

        return $actions;
    }

    /**
     * Scope to get all rows filtered, sorted.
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

        $query->usingSearchString($search)->sortable($sort);

        return $query->get();
    }

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\CostCenters\Database\Factories\CostCenter::new();
    }

    public function scopeSearchArabic($query, $searchTerm)
{
    $likeTerm = '%' . $searchTerm . '%';

    return $query->where(function ($q) use ($likeTerm) {

        $q->where('name', 'LIKE', $likeTerm);


        $q->orWhere(function ($jsonGroupQ) use ($likeTerm) {

            $jsonGroupQ->whereRaw('JSON_VALID(name) = 1')

                       ->where(function ($jsonSearchQ) use ($likeTerm) {
                            $jsonSearchQ->whereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', [$likeTerm])
                                        ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar\""))) LIKE ?', [$likeTerm])
                                        ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', [$likeTerm]);
                       });
        });
    });
}
    
}
