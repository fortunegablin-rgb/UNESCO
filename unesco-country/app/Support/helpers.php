<?php

use App\Support\Site;

if (! function_exists('zim_url')) {
    /**
     * Named route for the currently active language.
     *
     * Usage: zim_url('about'), zim_url('programmes.sector', ['sector' => 'culture'])
     */
    function zim_url(string $name, array $params = []): string
    {
        return Site::url($name, $params);
    }
}

if (! function_exists('zim_href')) {
    /**
     * Resolve a ['name' => …, 'params' => […]] content specification.
     */
    function zim_href(?array $spec, ?string $language = null): ?string
    {
        return Site::href($spec, $language);
    }
}

if (! function_exists('zim_content')) {
    /**
     * Read a value from the master institutional content file.
     *
     * Usage: zim_content('org.name')
     */
    function zim_content(?string $key = null, mixed $default = null): mixed
    {
        return $key === null
            ? Site::content()
            : data_get(Site::content(), $key, $default);
    }
}
