<?php

declare(strict_types=1);

// Text
if (! function_exists('theme_text_primary')) {
    /**
     * Text primary classes
     * @return string text primary classes
     */
    function theme_text_primary(): string {
        return "text-schemePrimary-black";
    }
}


// Buttons
if (! function_exists('theme_btn_primary')) {
    /**
     * Button primary classes
     * @param string  extra classes
     * @return string btn primary classes
     */
    function theme_btn_primary(string $extraClasses = ''): string {
        return 'bg-schemePrimary-blue hover:bg-schemeTertiary-blue text-white '.$extraClasses;
    }
}
