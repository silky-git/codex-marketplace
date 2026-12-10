<?php

namespace Modules\CustomFields\Models;

use App\Abstracts\Model;
use Bkwld\Cloner\Cloneable;
use Illuminate\Notifications\Notifiable;

class Field extends Model
{
    use Cloneable, Notifiable;

    protected $table = 'custom_fields_fields';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['company_id', 'name', 'code', 'icon', 'class', 'type_id', 'required', 'rule', 'enabled', 'locations', 'show'];

    /**
     * Clonable relationships.
     *
     * @var array
     */
    public $cloneable_relations = ['fieldTypeOption'];

    public function type()
    {
        return $this->belongsTo('Modules\CustomFields\Models\Type');
    }

    public function location()
    {
        return $this->belongsTo('Modules\CustomFields\Models\Location', 'locations', 'id');
    }

    public function fieldTypeOption()
    {
        return $this->hasMany('Modules\CustomFields\Models\FieldTypeOption', 'field_id', 'id');
    }

    public function fieldLocation()
    {
        return $this->hasOne('Modules\CustomFields\Models\FieldLocation', 'field_id', 'id');
    }

    public function field_values()
    {
        return $this->hasMany('Modules\CustomFields\Models\FieldValue', 'field_id', 'id');
    }

    public function scopeByLocation($query, $location_id)
    {
        return $query->where('locations', $location_id);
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
            'url' => route('custom-fields.fields.edit', $this->id),
            'permission' => 'update-custom-fields-fields',
        ];

        $actions[] = [
            'title' => trans('general.duplicate'),
            'icon' => 'file_copy',
            'url' => route('custom-fields.fields.duplicate', $this->id),
            'permission' => 'create-custom-fields-fields',
        ];

        $actions[] = [
            'type' => 'delete',
            'icon' => 'delete',
            'route' => 'custom-fields.fields.destroy',
            'permission' => 'delete-custom-fields-fields',
            'model' => $this,
        ];

        return $actions;
    }

    /**
     * A no-op callback that gets fired when a model is cloned and saved to the
     * database
     *
     * @param  Illuminate\Database\Eloquent\Model $src
     * @return void
     */
    public function onCloned($src)
    {
        $this->update(['code' => 'custom_field_' . $this->id]);
    }
}
