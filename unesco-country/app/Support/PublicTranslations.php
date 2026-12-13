<?php

namespace App\Support;

class PublicTranslations
{
    public static function content(array $content, string $locale): array
    {
        foreach ($content as $key => $value) {
            if (in_array($key, ['route', 'params', 'index_params'], true)) {
                continue;
            }
            if (is_array($value)) {
                $content[$key] = self::content($value, $locale);
            } elseif (is_string($value) && ! in_array($key, ['slug', 'icon', 'image', 'photo', 'src', 'poster', 'href', 'path', 'focus', 'index_route'], true)) {
                $content[$key] = __($value, [], $locale);
            }
        }

        return $content;
    }
}
