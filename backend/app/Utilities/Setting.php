<?php

namespace App\Utilities;

use App\Models\Kpi\Setting\Setting as SettingSetting;

class Setting
{
    private $key;
    private $value;

    public function __construct($key, $default = null) {
        $this->key = $key;
        $this->value = $this->getValue($key, $default);
    }

    public function set($value) {
        $this->value = $value;
    }

    public function save() {
        // Save the setting to the database using DB::table('settings') or Eloquent
        SettingSetting::updateOrInsert(['operator_user_id' => operator_id(), 'key' => $this->key], ['value' => $this->value]);
    }

    public function getValue($key, $default) {
        // Retrieve the value from the database using DB::table('settings') or Eloquent
        $setting = SettingSetting::where('key', $key)->first();

        return $setting ? $setting->value : $default;
    }

    public function getValueOrDefault() {
        return $this->value;
    }
}
