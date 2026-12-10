<?php

if (!function_exists('cache_prefix')) {
    function cache_prefix() {
        return company_id() . '_';
    }
}
