<?php

namespace App\Models\Common;

use App\Abstracts\Model;
use App\Models\Document\Document;
use App\Models\Setting\Tax;
use App\Utilities\Str;
use App\Traits\Currencies;
use App\Traits\HasTranslations;
use App\Traits\Media;
use Bkwld\Cloner\Cloneable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Modules\Inventory\Models\Modifier;
use Modules\Marketplace\Models\Reviews;
use Ramsey\Uuid\Type\Decimal;
use App\Traits\Modules;
use Carbon\Carbon;
use Modules\Warehouse\Models\BinLocationInventoryItems;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Inventory\Models\BundleItem;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Inventory\Models\ModifierGroup;
use Modules\Marketplace\Models\MarketplaceCategory;
use Modules\Marketplace\Models\Order;
use Modules\Pos\Models\SalesPromotion;

class Item extends Model
{
    use Cloneable, Currencies, HasFactory, Media, Modules, HasTranslations;

    public const PRODUCT_TYPE = 'product';
    public const SERVICE_TYPE = 'service';
    public const TEMP_TYPE    = 'temp';


    protected $table = 'items';

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['item_id', 'tax_ids', 'img', 'images_urls', 'picture', 'ean_upc_barcode', "inventory_item_sku", "sale_price_with_tax", "default_warehouse_id", "tax_percentage", "sale_price", "inclusive_tax_percentage"];


    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['company_id', 'type', 'name', 'description', 'short_description', 'sale_price', 'purchase_price', 'category_id', 'enabled', 'created_from', 'created_by', 'sku', 'unit', 'marketplace_category_id', 'minimum_quantity', 'maximum_quantity', 'tariffCode', 'tariffCodeDescriptionArabic', 'customsDuty', 'is_raw_material',  'is_made_in_saudi',];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'sale_price' => 'double',
        'purchase_price' => 'double',
        'enabled' => 'boolean',
        'is_raw_material' => 'boolean',
        'description' => 'json',
        'short_description' => 'json'
    ];

    public $translatable = ['name', 'short_description', 'description'];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope('warehouses', function (Builder $builder) {
            if (!app()->runningInConsole() && !Request()->routeIs('deliverect-order')) {
                // if not running in console user function will not be available
                $builder->whereHas('inventory', function ($query) {
                    return $query->whereIn('warehouse_id', getUserAllowedWarehouseIds());
                })->OrWhereDoesntHave('inventory');
            }
        });
    }
    /**
     * Sortable columns.
     *
     * @var array
     */
    protected $sortable = ['name', 'category.name', 'sale_price', 'purchase_price', 'enabled'];

    /**
     * @var array
     */
    public $cloneable_relations = ['taxes'];

    public function category()
    {
        return $this->belongsTo('App\Models\Setting\Category')->withoutGlobalScope('App\Scopes\Category')->withDefault(['name' => trans('general.na')]);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, ItemOrder::class, 'item_id', 'order_id');
    }
    public function inventoryAllCompanies()
    {
        return $this->hasMany('Modules\Inventory\Models\Item', 'item_id')->allcompanies();
    }

    public function taxes()
    {
        return $this->hasMany('App\Models\Common\ItemTax');
    }

    public function taxesData()
    {
        return $this->belongsToMany(Tax::class, 'item_taxes');
    }

    public function mtaxesData() //marketplace
    {
        return $this->belongsToMany(Tax::class, 'item_taxes')->allcompanies();
    }
    public function document_items()
    {
        return $this->hasMany('App\Models\Document\DocumentItem');
    }

    public function marketplacaCategory()
    {
        return $this->belongsTo(MarketplaceCategory::class, 'marketplace_category_id');
    }

    public function vendor()
    {
        return $this->belongsTo(Company::class);
    }

    public function bill_items()
    {
        return $this->document_items()->where('type', Document::BILL_TYPE);
    }

    public function scopeVendor($query)
    {
        $query->whereHas('company', function ($q) {
            return $q->where('type', 'vendor');
        });
    }

    public function invoice_items()
    {
        return $this->document_items()->where('type', Document::INVOICE_TYPE);
    }

    public function pos_items()
    {
        return $this->document_items()->where('type', Document::POS_ORDER);
    }

    public function credit_note_items()
    {
        return $this->document_items()->where('type', Document::CREDIT_NOTE_TYPE);
    }

    // public function scopeName($query, $name) scope loading from the trait hasTranslations
    // {
    //     return $query->where('name', '=', $name);
    // }

    public function scopeBilling($query, $billing)
    {
        return $query->where($billing . '_price', '=', null);
    }

    public function scopeWithoutTempType($query)
    {
        return $query->where('type', '!=', self::TEMP_TYPE);
    }

    public function modifiers()
    {
        return $this->belongsToMany(Modifier::class, 'inventory_item_modifiers', 'item_id', 'modifier_id');
    }

    public function itemGroupItem()
    {
        return $this->hasOne('Modules\Inventory\Models\ItemGroupItem', 'item_id');
    }

    public function modifiers_group()
    {
        return $this->belongsToMany(ModifierGroup::class, 'inventory_item_modifiers', 'item_id', 'modifier_group_id');
    }

    /**
     * Get all of the bin location inventory items for the Item
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bin_location_inventory_items()
    {
        return $this->hasMany(BinLocationInventoryItems::class, 'inventory_item_id', 'id');
    }

    /**
     * Get the item id.
     *
     * @return string
     */
    public function getItemIdAttribute()
    {
        return $this->id;
    }

    /**
     * Get the item id.
     *
     * @return string
     */
    public function getTaxIdsAttribute()
    {
        return $this->taxes()->pluck('tax_id');
    }

    /**
     * Scope autocomplete.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $filter
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAutocomplete($query, $filter)
    {
        return $query->where(function ($query) use ($filter) {
            foreach ($filter as $key => $value) {
                $query->orWhere($key, 'LIKE', "%" . $value  . "%");
            }
        });
    }

    /**
     * Sort by category name
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param $direction
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function categorySortable($query, $direction)
    {
        return $query->join('categories', 'categories.id', '=', 'items.category_id')
            ->orderBy('name', $direction)
            ->select('items.*');
    }

    public function getPriceAttribute()
    {
        return $this->sale_price ?? $this->purchase_price;
    }

    public function getInitialsAttribute($value)
    {
        return Str::getInitials($this->name);
    }

    /**
     * Get the current balance.
     *
     * @return string
     */
    public function getPictureAttribute($value)
    {
        if (!empty($value) && !$this->hasMedia('picture')) {
            return $value;
        } elseif (!$this->hasMedia('picture')) {
            return false;
        }

        return $this->getMedia('picture')->last();
    }

    /**
     * Get all available bin locations, stocks and other details .
     *
     * @return Collection|null
     */
    public function getBinLocationDetails(): ?Collection
    {
        if (!$this->moduleIsEnabled('warehouse')) {
            return null;
        }

        return collect($this->bin_location_inventory_items)->map(function ($item) {
            $bin = $item->load('bin')->bin;
            $bin->load('warehouse', 'shelve');
            return (object) [
                'company_id' => $item->company_id,
                'inventory_item_id' => $item->inventory_item_id,
                'bin_location_id' => $item->bin_location_id,
                'quantity' => $item->quantity,
                'bin' => $bin,
            ];
        });
    }

    /**
     * Get all item warehouse details .
     *
     * @return Collection|null
     */
    public function getWarehouseDetails(): ?Collection
    {
        if (!$this->moduleIsEnabled('warehouse')) {
            return null;
        }

        $userWarehouses = getUserAllowedWarehouseIds();

        return InventoryItem::where('company_id', company_id())
            ->where('item_id', $this->id)
            ->with('warehouse')
            ->whereIn('warehouse_id', $userWarehouses)
            ->get();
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
            'url' => route('items.edit', $this->id),
            'permission' => 'update-common-items',
        ];

        $actions[] = [
            'title' => trans('general.duplicate'),
            'icon' => 'file_copy',
            'url' => route('items.duplicate', $this->id),
            'permission' => 'create-common-items',
        ];

        $actions[] = [
            'type' => 'delete',
            'icon' => 'delete',
            'route' => 'items.destroy',
            'permission' => 'delete-common-items',
            'model' => $this,
        ];

        if (user()->can('create-salla-settings')) {
            $actions[] = [
                'title' => trans('general.duplicate_to_salla'),
                'icon' => 'exit_to_app',
                'url' => route('inventory.items.duplicate.to.salla', $this->id),
                'permission' => 'create-salla-settings',
            ];
        }

        if ($this->created_from == 'salla::ui') {
            unset($actions[2]);
            unset($actions[3]);
        }

        return $actions;
    }

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Database\Factories\Item::new();
    }

    /**
     * Get the current balance.
     *
     * @return string
     */
    public function getImgAttribute()
    {
        $image =  $this->picture;
        if (!empty($image)) {
            return route("image.get", ["path" => $image->getDiskPath()]);
        } else {
            return url('/modules/Pos/Resources/assets/img/item-placeholder.png');
        }
        return false;
    }

    public function getImagesUrlsAttribute()
    {
        if (!$this->hasMedia('images')) {
            return [];
        }

        return $this->getMedia('images')->map(function ($media) {
            return route("image.get", ["path" => $media->getDiskPath()]);
        });
    }


    public function getEanUpcBarcodeAttribute()
    {
        return $this->pos_barcode->code;
    }
    public function getInventoryItemSkuAttribute()
    {
        $item = $this->inventory()->first();

        if (!is_null($item) && !empty($sku = $item->sku)) {
            return $sku;
        }

        return "";
    }

    public function scopeProduct(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('type'), '=', self::PRODUCT_TYPE);
    }
    public function scopeService(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('type'), '=', self::SERVICE_TYPE);
    }

    public function scopeSearchArabic($query, $searchTerm)
    {
        $lowerCleanSearch = strtolower(trim($searchTerm, ' "\''));
        $likeTerm = '%' . $lowerCleanSearch . '%';

        return $query->where(function ($q) use ($likeTerm) {

            $q->where('name', 'LIKE', $likeTerm);

            $q->orWhere(function ($jsonGroupQ) use ($likeTerm) {

                $jsonGroupQ->whereRaw('JSON_VALID(name) = 1')

                           ->where(function ($jsonSearchQ) use ($likeTerm) {
                               $jsonSearchQ->whereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar-SA\""))) LIKE ?', [$likeTerm])
                                           ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ar\""))) LIKE ?', [$likeTerm]);

                               $jsonSearchQ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en-GB\""))) LIKE ?', [$likeTerm])
                                           ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"en\""))) LIKE ?', [$likeTerm]);

                               $jsonSearchQ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.\"ko-KR\""))) LIKE ?', [$likeTerm]);
                           });
            });

            $q->orWhere('description', 'LIKE', $likeTerm);
        });
    }

    public function getSalePriceWithTaxAttribute()
    {
        // exclude the inclusive tax from price
        $price = $this->sale_price / (1 + $this->inclusive_tax_percentage / 100);

        $currentBatch = InventoryItem::with('batch')->where('item_id', $this->id)->whereNotNull('batch_id')->where('opening_stock', '>', 0)->first();

        if (!isset($price) && isset($currentBatch)) {
            $price = $this->sale_price = $currentBatch->batch->sale_price;
        }

        $sale_price_with_tax = $price;

        $taxes = $this->taxes;
        if ($taxes) {
            foreach ($taxes as $tax) {
                $sale_price_with_tax += $price * ($tax->tax->rate / 100);
            }
        }
        return (float) number_format($sale_price_with_tax, 2, '.', '');
    }

    function warehouseInventoryItem()
    {

        if (!isset(request()->location_id)) {
            return false;
        }

        return InventoryItem::where('company_id', company_id())
            ->where('item_id', $this->id)
            ->where('warehouse_id', request()->location_id)
            ->first();
    }

    public function bundle_items()
    {
        return $this->hasMany(BundleItem::class, 'item_id', 'id');
    }

    public function getDefaultWarehouseIdAttribute()
    {
        return optional(InventoryItem::where('item_id', $this->id)
            ->where('default_warehouse', "1")
            ->first())->warehouse_id;
    }

    public function getTaxPercentageAttribute()
    {

        $taxes = $this->taxes;
        $tax_percentage = 0;
        if ($taxes) {
            foreach ($taxes as $tax) {
                $tax_percentage += $tax->tax->rate;
            }
        }
        return (float) number_format($tax_percentage, 2, '.', '');
    }

    /**
     * Accessor for the sale_price attribute. if there is any promotion for the item return the sale price in promotion
     *
     * @param  mixed  $value
     * @return string
     */
    public function getSalePriceAttribute($value)
    {
        $currentBatch = InventoryItem::with('batch')->where('item_id', $this->id)->whereNotNull('batch_id')->where('opening_stock', '>', 0)->first();

        if (!isset($value) && isset($currentBatch)) {
            $value  = $currentBatch->batch->sale_price;
        }

        if (Request()->route()->getName() == "pos.items.index") {
            $now = Carbon::now(); // Get the current date and time
            $itemPromotion = SalesPromotion::where('start_date', '<=', $now->format('Y-m-d'))
                ->where('end_date', '>=', $now->format('Y-m-d'))
                ->where('start_time', '<=', $now->format('H:i'))
                ->where('end_time', '>=', $now->format('H:i'))
                ->whereHas('salePromotionItems', function (Builder $query) {
                    return $query->where('item_id', $this->id);
                })
                ->whereHas('salePromotionDays', function (Builder $query) use ($now) {
                    return $query->where('day', strtolower($now->format('l')));
                })->first();
            if (isset($itemPromotion)) {
                $value = $value - ($value * ($itemPromotion->discount_percentage / 100));
            }
        }
        return $value;
    }


    // validate the items that will be displayed in the pos menu scope
    public function scopeSelectedForSale(Builder $query): Builder
    {
        return $query->where('sale_price', '>', '0');
    }


    public function getInclusiveTaxPercentageAttribute()
    {

        $taxes = $this->taxes()->whereHas('tax', function ($q) {
            return $q->where('type', 'inclusive');
        })->get();
        $tax_percentage = 0;
        if ($taxes) {
            foreach ($taxes as $tax) {
                $tax_percentage += $tax->tax->rate;
            }
        }
        return (float) number_format($tax_percentage, 2, '.', '');
    }


    public function reviews()
    {
        return $this->morphTo(Reviews::class, 'reviewable');
    }

    public function alternative()
    {
        return $this->belongsToMany(Item::class, 'product_alternatives', 'item_id', 'alternative_id')->allCompanies();
    }

    protected function getSearchStringAttributes()
    {
        return [
            'name',
        ];
    }
}
