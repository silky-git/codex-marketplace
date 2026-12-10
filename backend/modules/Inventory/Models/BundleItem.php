<?php

namespace Modules\Inventory\Models;

use App\Abstracts\Model;
use Bkwld\Cloner\Cloneable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;

class BundleItem extends Model
{
    use Cloneable, HasFactory;

    protected $table = 'bundle_items';

    protected $fillable = [
        'bundle_id',
        'item_id',
    ];

    public $guarded = ['id'];

}
