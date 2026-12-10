<?php

namespace Modules\Marketplace\Models;

use App\Abstracts\Model;
use App\Models\Common\Item;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Marketplace\Models\MarketplaceCategory as ModelsMarketplaceCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Plank\Mediable\Mediable;

class MarketplaceCategory extends Model
{
    use HasFactory, HasTranslations, Mediable;

    protected $guarded = ['id'];

    public $translatable = ['name'];

    protected $casts = ['is_featured' => 'boolean',];


    //relations
    public function items()
    {
        return $this->hasMany(Item::class, 'marketplace_category_id')->allcompanies();
    }

    public function parentCategory()
    {
        return $this->belongsTo(ModelsMarketplaceCategory::class, 'marketplace_category_id');
    }

    public function children()
    {
        return $this->hasMany(ModelsMarketplaceCategory::class, 'marketplace_category_id');
    }

    /**
     * Scope gets only parent categories.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeParent($query)
    {
        return $query->whereNull('marketplace_category_id');
    }

    /**
     * Scope gets subcategories of specific parent category.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $parent_category_id
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfParent($query, $parent_category_id)
    {
        return $query->where('marketplace_category_id', $parent_category_id);
    }


    /**
     * Scope Polymer category (JSON name, any key, case-insensitive)
     */
    public function scopePolymerCategory(Builder $query): Builder
    {
        return $query
            ->whereRaw('JSON_VALID(`name`) = 1')
            ->where(function (Builder $q) {
                $q->whereRaw(
                    "JSON_SEARCH(LOWER(`name`), 'one', ?) IS NOT NULL",
                    ['polymer']
                )
                    ->orWhereRaw(
                        "JSON_SEARCH(LOWER(`name`), 'one', ?) IS NOT NULL",
                        ['بوليمر']
                    )
                    ->orWhereRaw(
                        "JSON_SEARCH(LOWER(`name`), 'one', ?) IS NOT NULL",
                        ['폴리머']
                    );
            });
    }



}
