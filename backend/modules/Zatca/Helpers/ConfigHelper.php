<?php

namespace Modules\Zatca\Helpers;

use Exception;

class ConfigHelper
{
    /**
     * get the environment value.
     *
     * @return string
     */
    public static function environment()
    {
        return self::get('zatca.app.environment') ?? null;
    }

    /**
     * determine if environment is production or local for testing.
     *
     * @return bool
     */
    public static function isProduction(): bool
    {
        return self::environment() === 'production' ?? false;
    }

    /**
     * get the portal based on environment.
     *
     * @return string
     */
    public static function portal(): string
    {
        $portal = self::isProduction() ? self::get('zatca.portals.production') : self::get('zatca.portals.local');

        if(! $portal) {
            throw new Exception('You must set the portal configuration !');
        }

        return $portal;
    }

    /**
     * Must allow specific environment(s) to continue.
     *
     * @param  string|array $environment
     * @return void
     * @throws Exception
     */
    public static function mustAllow(string|array $environment): void
    {
        $currentEnv = self::environment();

        if (is_string($environment)) {
            $environment = [$environment]; // Convert string to array for uniform handling
        }

        if (!in_array($currentEnv, $environment, true)) {
            throw new Exception("Your configuration must be one of: " . implode(', ', $environment) . "!");
        }
    }

    /**
     * get key from config file
     *
     * @param  string $key
     * @return mixed|null
     */
    protected static function get(string $key)
    {
        if(function_exists('config')) {
            // when codeigniter v4 framework
            if(is_object(config('zatca'))) {
                $config = explode('.', str_replace('zatca.', '', $key));
                return  config('zatca')->zatca[$config[0]][$config[1]];
            }
            // when laravel framework
            else {
                return config($key);
            }
        }
        elseif(function_exists('config_item')) {
            // when codeigniter old versions framework
            return config_item($key);
        }
        else {
            throw new Exception("Unhandeled config identifier!");
        }
    }
}
