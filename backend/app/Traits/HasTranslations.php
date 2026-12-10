<?php

namespace App\Traits;

use App\Builders\TranslationBuilder;
use Spatie\Translatable\HasTranslations as BaseHasTranslations;

trait HasTranslations
{
    use BaseHasTranslations;

    public function toArray()
    {
        $attributes = parent::toArray();
        foreach ($this->getTranslatableAttributes() as $field) {
            $attributes[$field] = $this->getTranslation($field, \App::getLocale());
        }
        return $attributes;
    }

    public function getTranslation(string $key, string $locale, bool $useFallbackLocale = true)
    {
        $locale = $this->normalizeLocale($key, $locale, $useFallbackLocale);

        $translations = $this->getTranslations($key);


        $translation = $translations[$locale] ?? current(array_filter($translations));

        if ($this->hasGetMutator($key)) {
            return $this->mutateAttribute($key, $translation);
        }

        return $translation;
    }

    public function setTranslations(string $key, array $translations): self
    {
        $this->guardAgainstNonTranslatableAttribute($key);

        if (!empty($translations)) {
            foreach ($translations as $locale => $translation) {
                $this->setTranslation($key, str_replace('_', '-', $locale), $translation);
            }
        } else {
            $this->attributes[$key] = $this->asJson([]);
        }

        return $this;
    }


    public function newEloquentBuilder($query)
    {
        return new TranslationBuilder($query);
    }


    public function scopeName($query, $name, $column = "name")
    {
        $attr = $this->getModel()->getTranslatableAttributes();
        $normalizedName = (is_array($name)) ? array_map('strtolower', $name) : strtolower($name);

        if (in_array($column, $attr)) {
            $table = $this->getModel()->getTable();
            if (is_array($name)) {
                foreach ($name as $key => $value) {
                    $normalizedValue = (is_array($value)) ? array_map('strtolower', $value) : strtolower($value);
                    $query->orWhereRaw("JSON_SEARCH(LOWER(`" . $table . "`.`" . $column . "`), 'one', ? ) IS NOT NULL", [$normalizedValue]);
                    // $query->orWhereRaw("JSON_SEARCH(`" . $table . "`.`" . $column . "`, 'one', ? ) IS NOT NULL", [$value]);
                }
                return $query;
            }

            
            return $query->whereRaw("JSON_SEARCH(LOWER(`" . $table . "`.`" . $column . "`), 'one', ? ) IS NOT NULL", [$normalizedName]);
        }

        return $query->whereRaw("LOWER(`name`) = ?", [$normalizedName]);
    }

    
    public function getFormattedTranslations(string $key)
    {
        $translations = $this->getTranslations($key);
        
        unset($translations['ko-KR']);

        return $translations;
    }

}
