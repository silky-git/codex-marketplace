<?php

namespace Modules\Assets\Models;

use App\Abstracts\Model;
use App\Models\Document\Document;
use App\Models\Setting\Category;
use App\Traits\Media;
use Bkwld\Cloner\Cloneable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Assets\Database\Factories\Asset as AssetFactory;

class Asset extends Model
{
    use Cloneable, HasFactory, Media;

    protected $table = 'assets_assets';

    protected $fillable = [
        'company_id',
        'name',
        'description',
        'category_id',
        'serial_number',
        'bill_id',
        "depreciation_method",
        "period",
        "in_service_date",
        "salvage_value",
        "period_duration",
        "useful_life",
        "depreciation_value",
        "depreciation_end_date",
        "depreciation_percentage",
    ];

    protected $sortable = ['name', 'serial_number'];

    protected $append = ['depreciation_period_full',"depreciation_method_full"];

    public $cloneable_relations = ['allotments'];

    protected $dates = ['in_service_date'];


    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class)
            ->withDefault(['name' => trans('general.na')]);
    }

    public function bill(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'bill_id');
    }

    public function allotments(): HasMany
    {
        return $this->hasMany(Allotment::class);
    }

    public function latest_allotment(): HasOne
    {
        return $this->hasOne(Allotment::class)
            ->latestOfMany('given_date')
            ->withDefault([
                'employee_name' => trans('general.na'),
            ]);
    }

    public function getStatusAttribute(): string
{
    $latest_allotment = $this->latest_allotment;

    if (isset($latest_allotment->given_date)) {
        if ($latest_allotment->given_date->isPast()) {
            $condition = isset($latest_allotment->return_date) ? $latest_allotment->return_date->isPast() : false;
        } else {
            $condition = true;
        }
    } else {
        $condition = true;
    }

    if ($condition) {
        $message = trans('assets::assets.statuses.available');
        $bg = 'bg-schemePrimary-green';
        $text = 'text-white';
    } else {
        $message = trans('assets::assets.statuses.allotted');
        $bg = 'bg-schemePrimary-red';
        $text = 'text-white';
    }

    return '<span class="px-2.5 py-1 text-xs font-medium rounded-xl ' . $bg . ' ' . $text . '">' . $message . '</span>';
}


    public function getAttachmentAttribute($value = null)
    {
        if (!empty($value) && !$this->hasMedia('attachment')) {
            return $value;
        } elseif (!$this->hasMedia('attachment')) {
            return false;
        }

        return $this->getMedia('attachment')->all();
    }

    /**
     * Get the line actions.
     *
     * @return array
     */
    public function getLineActionsAttribute()
    {
        return [
            [
                'title' => trans('general.show'),
                'icon' => 'visibility',
                'url' => route('assets.assets.show', $this->id),
                'permission' => 'read-sales-customers',
            ],
            [
                'title' => trans('general.edit'),
                'icon' => 'edit',
                'url' => route('assets.assets.edit', $this->id),
                'permission' => 'update-sales-customers',
            ],
            [
                'title' => trans('general.duplicate'),
                'icon' => 'file_copy',
                'url' => route('assets.assets.duplicate', $this->id),
                'permission' => 'create-assets-assets',
            ],
            [
                'title' => trans('assets::assets.allot'),
                'url' => route('assets.assets.show', $this->id) . '?action=allot',
                'permission' => 'create-assets-allotments',
            ],
            [
                'type' => 'delete',
                'title' => 'assets::general.assets',
                'route' => 'assets.assets.destroy',
                'permission' => 'delete-assets-assets',
                'model' => $this,
            ],
        ];
    }

    /*
    *get Depreciation Period attribute
    *
    */
    public function getDepreciationPeriodFullAttribute()
    {
        $period = $this->period;
        $period_duration = $this->period_duration;

        return $period . ' ' . trans("assets::assets.".$period_duration);
    }

    /*
    *get Depreciation method attribute
    *
    */
    public function getDepreciationMethodFullAttribute($value)
    {
        $depreciation_method = $this->depreciation_method;

        $depreciation_methods = trans()->get('assets::assets.depreciation_methods');

        return $depreciation_methods[$depreciation_method] ?? '';
    }

    protected static function newFactory(): AssetFactory
    {
        return AssetFactory::new();
    }

    
}
