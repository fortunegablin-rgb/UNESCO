<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WebsiteCms
{
    public static function bannerSlides(string $locale = 'en'): array
    {
        $content = Site::content($locale);
        if (isset($content['home']['banner_slides'])) {
            return $content['home']['banner_slides'];
        }
        $overrides = array_replace_recursive(Site::contentOverrides(), Site::contentOverrides($locale));
        $media = $overrides['media'] ?? [];
        if (array_key_exists('hero_slides', $media) || array_key_exists('hero_images', $media)) {
            return array_values(array_merge($content['media']['hero_slides'] ?? [], $content['media']['hero_images'] ?? []));
        }
        $clips = collect(File::glob(public_path('videos/clips/*.mp4')))->sort()->map(fn ($path) => [
            'type' => 'video', 'src' => 'videos/clips/'.basename($path),
            'poster' => is_file(substr($path, 0, -4).'.jpg') ? 'videos/clips/'.basename(substr($path, 0, -4).'.jpg') : null,
        ])->values()->all();

        return $clips ?: array_merge($content['media']['hero_slides'] ?? [], $content['media']['hero_images'] ?? []);
    }

    public static function notices(?string $surface = null): array
    {
        return collect(Site::content()['notices']['items'] ?? [])->filter(function (array $notice) use ($surface): bool {
            if (empty($notice['title']) || ($notice['draft'] ?? false) || (isset($notice['published']) && ! $notice['published'])) {
                return false;
            }
            if ($surface && isset($notice['in_'.$surface]) && ! $notice['in_'.$surface]) {
                return false;
            }
            if (! empty($notice['date']) && $notice['date'] > today()->toDateString()) {
                return false;
            }

            return empty($notice['expires_at']) || $notice['expires_at'] >= today()->toDateString();
        })->values()->all();
    }

    public static function noticeAnchor(array $notice): string
    {
        return 'notice-'.Str::slug($notice['id'] ?? $notice['title']);
    }

    public static function mediaOptions(string $type = 'image'): array
    {
        $paths = $type === 'image' ? array_values(array_filter(Site::imageInventory(), fn ($path) => preg_match('/\.(jpe?g|png|webp|gif|svg)$/i', $path))) : [];
        foreach ([public_path('videos') => 'videos/'] as $folder => $prefix) {
            if (! is_dir($folder)) {
                continue;
            }
            foreach (File::allFiles($folder) as $file) {
                $extensions = $type === 'video' ? ['mp4', 'webm'] : ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                if (! in_array(strtolower($file->getExtension()), $extensions, true)) {
                    continue;
                }
                $paths[] = $prefix.str_replace(DIRECTORY_SEPARATOR, '/', substr($file->getPathname(), strlen($folder) + 1));
            }
        }
        foreach (Storage::disk('public')->allFiles() as $file) {
            if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), $type === 'video' ? ['mp4', 'webm'] : ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                $paths[] = 'storage/'.$file;
            }
        }

        return collect($paths)->unique()->mapWithKeys(fn ($path) => [$path => Str::headline(pathinfo($path, PATHINFO_FILENAME)).' · '.basename(dirname($path))])->sort()->all();
    }

    public static function linkRules(): array
    {
        return ['nullable', 'string', 'max:2048', fn () => function (string $attribute, mixed $value, \Closure $fail) {
            if ($value && ! (preg_match('~^https?://~i', $value) && filter_var($value, FILTER_VALIDATE_URL)) && ! (str_starts_with($value, '/') && ! str_starts_with($value, '//') && ! str_contains($value, '\\'))) {
                $fail('Use a website address beginning with https:// or a page link beginning with /.');
            }
        }];
    }

    public static function pages(string $locale): array
    {
        $content = Site::content($locale);
        $pages = [
            'home' => ['label' => 'Homepage sections', 'group' => 'Main pages', 'path' => 'home', 'url' => '/'.$locale, 'except' => ['hero', 'banner_slides']],
            'about' => ['label' => 'About the Commission & leadership', 'group' => 'Main pages', 'path' => 'about', 'url' => '/'.$locale.'/about'],
            'heritage' => ['label' => 'UNESCO in Zimbabwe introduction', 'group' => 'Main pages', 'path' => 'heritage', 'url' => '/'.$locale.'/unesco-in-zimbabwe', 'except' => ['collections']],
            'opportunities' => ['label' => 'Opportunities', 'group' => 'Main pages', 'path' => 'opportunities', 'url' => '/'.$locale.'/opportunities'],
            'partnerships' => ['label' => 'Partnerships', 'group' => 'Main pages', 'path' => 'partnerships', 'url' => '/'.$locale.'/partnerships'],
            'conventions' => ['label' => 'Conventions', 'group' => 'Main pages', 'path' => 'conventions', 'url' => '/'.$locale.'/unesco-in-zimbabwe/conventions'],
            'media' => ['label' => 'Media centre introduction', 'group' => 'Main pages', 'path' => 'media', 'url' => '/'.$locale.'/media-centre', 'except' => ['hero_slides', 'hero_images', 'gallery_photos', 'gallery_videos']],
            'news' => ['label' => 'News introduction', 'group' => 'Main pages', 'path' => 'news', 'url' => '/'.$locale.'/news'],
            'events' => ['label' => 'Events introduction', 'group' => 'Main pages', 'path' => 'events', 'url' => '/'.$locale.'/events'],
            'publications' => ['label' => 'Publications introduction', 'group' => 'Main pages', 'path' => 'publications', 'url' => '/'.$locale.'/publications'],
            'identity' => ['label' => 'Organisation & footer', 'group' => 'Website settings', 'path' => 'org', 'url' => '/'.$locale],
            'contact' => ['label' => 'Contact details', 'group' => 'Website settings', 'path' => 'contact', 'url' => '/'.$locale.'/contact'],
            'metadata' => ['label' => 'Search engine description', 'group' => 'Website settings', 'path' => 'meta', 'url' => '/'.$locale],
        ];
        foreach ($content['sectors'] as $slug => $sector) {
            $pages['sector-'.$slug] = ['label' => $sector['name'], 'group' => 'Programme areas', 'path' => 'sectors.'.$slug, 'url' => '/'.$locale.'/programmes/'.$slug, 'except' => ['programmes']];
            foreach ($sector['programmes'] as $key => $programme) {
                $pages['programme-'.$slug.'-'.$key] = ['label' => $programme['name'], 'group' => 'Existing programme pages', 'path' => 'sectors.'.$slug.'.programmes.'.$key, 'url' => '/'.$locale.'/programmes/'.$slug.'/'.$key];
            }
        }
        foreach ($content['heritage']['collections'] as $slug => $collection) {
            $pages['collection-'.$slug] = ['label' => $collection['label'], 'group' => 'Heritage & sites', 'path' => 'heritage.collections.'.$slug, 'url' => '/'.$locale.'/unesco-in-zimbabwe/'.$slug, 'except' => ['items']];
            foreach ($collection['items'] ?? [] as $key => $item) {
                $pages['heritage-'.$slug.'-'.$key] = ['label' => $item['name'], 'group' => 'Heritage & sites', 'path' => 'heritage.collections.'.$slug.'.items.'.$key, 'url' => '/'.$locale.'/unesco-in-zimbabwe/'.$slug.'/'.$key];
            }
        }

        return $pages;
    }

    public static function fields(array $target, string $base = '', string $group = 'Page content'): array
    {
        $fields = [];
        $skip = ['slug', 'icon', 'image', 'photo', 'src', 'poster', 'type', 'href', 'route', 'path', 'focus', 'index_route', 'index_params', 'featured', 'date', 'social'];
        foreach ($target as $key => $value) {
            if (in_array($key, $skip, true)) {
                continue;
            }
            $path = ltrim($base.'.'.$key, '.');
            $label = Str::headline(is_numeric($key) ? 'Paragraph '.($key + 1) : $key);
            if (is_array($value)) {
                if ($value !== [] && array_is_list($value) && collect($value)->every(fn ($v) => is_string($v))) {
                    $fields[] = ['id' => sha1($path), 'path' => $path, 'label' => $label, 'group' => $group, 'type' => 'list', 'value' => implode("\n\n", $value)];
                } else {
                    $fields = array_merge($fields, self::fields($value, $path, $value['heading'] ?? $value['label'] ?? $value['name'] ?? $label));
                }
            } elseif ((is_string($value) && ! preg_match('~^(images/|videos/|https?://|#|storage/)~', $value)) || in_array($key, ['email', 'phone'], true)) {
                $fields[] = ['id' => sha1($path), 'path' => $path, 'label' => $label, 'group' => $group, 'type' => $key === 'email' ? 'email' : 'text', 'value' => $value ?? ''];
            }
        }

        return $fields;
    }
}
