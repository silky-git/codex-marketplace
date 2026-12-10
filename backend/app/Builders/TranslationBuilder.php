<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;

class TranslationBuilder extends Builder
{

    /**
     * Get the first record matching the attributes or create it.
     *
     * @param  array  $attributes
     * @param  array  $values
     * @return \Illuminate\Database\Eloquent\Model|static
     */
    public function firstOrCreate(array $attributes = [], array $values = [])
    {
        $query = $this;
        $main_attributes = $attributes;
        $table = $this->getModel()->getTable();

        if (method_exists($this->getModel(), 'getTranslatableAttributes')) {
            $attr = $this->getModel()->getTranslatableAttributes();
            $attributes = array_diff_key($attributes, array_flip($attr));

            foreach ($attr as $field) {
                if (isset($main_attributes[$field])) {
                    if (is_array($main_attributes[$field])) {
                        foreach ($main_attributes[$field] as $key => $value) {
                            $query->WhereRaw("JSON_SEARCH(`" . $table . "`.`" . $field . "`, 'one', ?) IS NOT NULL", [$value]);
                        }
                    } else {
                        $query->whereRaw("JSON_SEARCH(`" . $table . "`.`" . $field . "`, 'one', ?) IS NOT NULL", [$main_attributes[$field]]);
                    }
                }
            }
        }

        $query->where($attributes);

        if (!is_null($instance = $query->first())) {
            return $instance;
        }

        return tap($this->newModelInstance(array_merge($main_attributes, $values)), function ($instance) {
            $instance->save();
        });
    }

    /**
     * Get the first record matching the attributes or instantiate it.
     *
     * @param  array  $attributes
     * @param  array  $values
     * @return \Illuminate\Database\Eloquent\Model|static
     */
    public function firstOrNew(array $attributes = [], array $values = [])
    {
        $query = $this;
        $main_attributes = $attributes;
        $table = $this->getModel()->getTable();

        if (method_exists($this->getModel(), 'getTranslatableAttributes')) {
            $attr = $this->getModel()->getTranslatableAttributes();
            $attributes = array_diff_key($attributes, array_flip($attr));

            foreach ($attr as $field) {
                if (isset($main_attributes[$field])) {
                    if (is_array($main_attributes[$field])) {
                        foreach ($main_attributes[$field] as $key => $value) {
                            $query->whereRaw("JSON_SEARCH(`" . $table . "`.`" . $field . "`, 'one', ?) IS NOT NULL", [$value]);
                        }
                    } else {
                        $query->whereRaw("JSON_SEARCH(`" . $table . "`.`" . $field . "`, 'one', ?) IS NOT NULL", [$main_attributes[$field]]);
                    }
                }
            }
        }

        $query->where($attributes);

        if (!is_null($instance = $query->first())) {
            return $instance;
        }


        return $this->newModelInstance(array_merge($main_attributes, $values));
    }
}
