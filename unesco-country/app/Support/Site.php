<?php

namespace App\Support;

use App\Models\Article;
use App\Models\Programme;
use App\Models\Setting;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Read-side helpers over config/zimnatcom.php.
 *
 * Keeps navigation, lookups and the site search index in one place so that
 * editorial changes to the content file flow through the whole site.
 */
class Site
{
    /** Master content array. */
    public static function content(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $defaults = config('zimnatcom', []);
        $overrides = Cache::remember('site.content.overrides', 60, function (): array {
            $value = Setting::query()->where('key', 'site_content_overrides')->value('value');
            $decoded = is_string($value) ? json_decode($value, true) : null;

            return is_array($decoded) ? $decoded : [];
        });

        $content = self::mergeContent($defaults, $overrides);
        if ($locale !== 'en') {
            $content = PublicTranslations::content($content, $locale);
            $content = self::mergeContent($content, self::contentOverrides($locale));
        }

        return $content;
    }

    private static function mergeContent(array $defaults, array $overrides): array
    {
        foreach ($overrides as $key => $value) {
            if (is_array($value) && isset($defaults[$key]) && is_array($defaults[$key]) && ! array_is_list($value)) {
                $defaults[$key] = self::mergeContent($defaults[$key], $value);
            } else {
                $defaults[$key] = $value;
            }
        }

        return $defaults;
    }

    public static function saveContentOverrides(array $overrides, ?string $locale = null): void
    {
        Setting::updateOrCreate(
            ['key' => ($locale && $locale !== 'en') ? 'site_content_overrides_'.$locale : 'site_content_overrides'],
            ['group' => 'content', 'value' => json_encode($overrides, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)],
        );
        Cache::forget('site.content.overrides');
    }

    public static function contentOverrides(?string $locale = null): array
    {
        $key = ($locale && $locale !== 'en') ? 'site_content_overrides_'.$locale : 'site_content_overrides';
        $value = Setting::query()->where('key', $key)->value('value');
        $decoded = is_string($value) ? json_decode($value, true) : null;

        return is_array($decoded) ? $decoded : [];
    }

    public static function image(string $path): string
    {
        foreach (array_unique([url('/'), rtrim(config('app.url'), '/')]) as $origin) {
            if (str_starts_with($path, $origin.'/')) {
                $path = substr($path, strlen($origin) + 1);
                break;
            }
        }
        $overrides = Cache::remember('site.image.overrides', 60, function (): array {
            $value = Setting::query()->where('key', 'site_image_overrides')->value('value');
            $decoded = is_string($value) ? json_decode($value, true) : null;

            return is_array($decoded) ? $decoded : [];
        });
        $resolved = $overrides[$path] ?? $path;
        $url = str_starts_with($resolved, '/') ? url($resolved) : asset($resolved);
        $absolutePath = public_path(ltrim($resolved, '/'));

        if (! str_starts_with($resolved, 'http') && ! is_file($absolutePath) && ! (str_starts_with($resolved, 'storage/') && Storage::disk('public')->exists(substr($resolved, 8)))) {
            return asset($path);
        }

        return $url;
    }

    public static function renderRichText(string|array|null $content): string
    {
        $html = RichContentRenderer::make($content)->toHtml();

        return preg_replace_callback('~(<img\b[^>]*\bsrc=)([\"\'])(.*?)\2~i', fn ($match) => $match[1].$match[2].e(self::image(html_entity_decode($match[3], ENT_QUOTES))).$match[2], $html);
    }

    public static function saveImageOverrides(array $overrides): void
    {
        Setting::updateOrCreate(
            ['key' => 'site_image_overrides'],
            ['group' => 'media', 'value' => json_encode($overrides, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)],
        );
        Cache::forget('site.image.overrides');
    }

    public static function imageOverrides(): array
    {
        $value = Setting::query()->where('key', 'site_image_overrides')->value('value');
        $decoded = is_string($value) ? json_decode($value, true) : null;

        return is_array($decoded) ? $decoded : [];
    }

    public static function imageInventory(): array
    {
        $paths = array_fill_keys([
            'Logo_UNESCO_2021_blue.webp', 'unesco-icon.png', 'images/great-zim-view.jpg',
            'images/great-zimbabwe.jpg', 'images/news/science-partnership.jpg',
            'videos/zim-flag-wash.mp4',
        ], true);
        foreach (File::allFiles(public_path('images')) as $file) {
            if (in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true)) {
                $relative = 'images/'.str_replace(DIRECTORY_SEPARATOR, '/', substr($file->getPathname(), strlen(public_path('images')) + 1));
                $paths[$relative] = $relative;
            }
        }
        $walk = function (mixed $value) use (&$walk, &$paths): void {
            if (is_array($value)) {
                foreach ($value as $child) {
                    $walk($child);
                }
            } elseif (is_string($value) && preg_match('/^(?:images|videos)\/[^\s]+\.(?:jpe?g|png|webp|gif|mp4|webm)$/i', $value)) {
                $paths[$value] = $value;
            }
        };
        $walk(config('zimnatcom', []));
        $walk(self::content('en'));
        $walk(self::content('fr'));
        foreach (Storage::disk('public')->allFiles() as $file) {
            if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true)) {
                $paths['storage/'.$file] = 'storage/'.$file;
            }
        }

        return array_keys($paths);
    }

    public static function org(string $key, mixed $default = null): mixed
    {
        return data_get(self::content(), 'org.'.$key, $default);
    }

    /* ---------------------------------------------------------------------
       Lookups
       --------------------------------------------------------------------- */

    /** @return array<string, array> */
    public static function sectors(): array
    {
        $sectors = self::content()['sectors'] ?? [];
        foreach (Programme::withTrashed()->get() as $record) {
            $baseline = [];
            foreach ($sectors as &$sector) {
                if (isset($sector['programmes'][$record->slug])) {
                    $baseline = $sector['programmes'][$record->slug];
                    unset($sector['programmes'][$record->slug]);
                }
            }
            unset($sector);
            if ($record->trashed() || $record->status !== 'active' || ! isset($sectors[$record->sector])) {
                continue;
            }
            $locale = app()->getLocale();
            $html = $record->getTranslation('content', $locale);
            $sectors[$record->sector]['programmes'][$record->slug] = array_merge($baseline, [
                'slug' => $record->slug,
                'name' => $record->getTranslation('title', $locale),
                'summary' => $record->getTranslation('description', $locale),
                'kind' => __('Programme'),
                'blocks' => filled($html) ? [['type' => 'rich_text', 'html' => $html]] : ($baseline['blocks'] ?? []),
            ]);
        }

        return $sectors;
    }

    public static function sector(string $slug): ?array
    {
        return self::sectors()[$slug] ?? null;
    }

    public static function programme(string $sector, string $programme): ?array
    {
        return self::sector($sector)['programmes'][$programme] ?? null;
    }

    /** @return array<string, array> */
    public static function collections(): array
    {
        return self::content()['heritage']['collections'] ?? [];
    }

    public static function collection(string $slug): ?array
    {
        return self::collections()[$slug] ?? null;
    }

    public static function heritageItem(string $collection, string $slug): ?array
    {
        return self::collection($collection)['items'][$slug] ?? null;
    }

    /* ---------------------------------------------------------------------
       Route resolution
       --------------------------------------------------------------------- */

    /**
     * Resolve a ['name' => ..., 'params' => [...]] specification into a URL,
     * optionally pinned to a language prefix.
     */
    public static function href(?array $spec, ?string $language = null): ?string
    {
        if (! $spec || empty($spec['name'])) {
            return null;
        }

        $params = $spec['params'] ?? [];

        if ($language) {
            $params = array_merge(['language' => $language], $params);
        }

        try {
            return route($spec['name'], $params);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Resolve a named route for the currently active language.
     *
     * The language segment is always supplied explicitly, so views never depend
     * on URL::defaults or an inherited $language variable.
     */
    public static function url(string $name, array $params = []): string
    {
        try {
            return route($name, array_merge(['language' => app()->getLocale()], $params));
        } catch (\Throwable) {
            return url('/'.app()->getLocale());
        }
    }

    /* ---------------------------------------------------------------------
       Navigation
       --------------------------------------------------------------------- */

    /**
     * Primary navigation: flat entries and mega-menu groups.
     *
     * @return array<int, array>
     */
    public static function navigation(): array
    {
        // The programmes panel presents the five areas of competence only. The
        // individual programmes are listed on each sector page, so the menu
        // stays a single level deep instead of exposing all 30 programme links.
        $sectorColumns = [];
        foreach (self::sectors() as $sector) {
            $sectorColumns[] = [
                'label' => $sector['name'],
                'icon' => $sector['icon'] ?? null,
                'description' => $sector['card'] ?? null,
                'meta' => count($sector['programmes']),
                'href' => self::href(['name' => 'programmes.sector', 'params' => ['sector' => $sector['slug']]]),
            ];
        }

        $heritageChildren = [];
        foreach (self::collections() as $collection) {
            $heritageChildren[] = [
                'label' => $collection['label'],
                'description' => $collection['summary'] ?? null,
                'count' => count($collection['items'] ?? []),
                'href' => $collection['items'] ?? []
                    ? self::href(['name' => 'heritage.collection', 'params' => ['collection' => $collection['slug']]])
                    : self::href(['name' => $collection['index_route'], 'params' => $collection['index_params'] ?? []]),
            ];
        }
        $heritageChildren[] = [
            'label' => __('messages.nav.conventions'),
            'description' => 'UNESCO conventions, recommendations and other instruments relevant to Zimbabwe.',
            'count' => null,
            'href' => self::href(['name' => 'heritage.conventions']),
        ];

        return [
            [
                'label' => __('messages.nav.home'),
                'href' => self::href(['name' => 'home']),
            ],
            [
                'label' => __('messages.nav.about'),
                'href' => self::href(['name' => 'about']),
                'children' => [
                    ['label' => __('messages.nav.about_commission'), 'description' => 'Mandate, functions, vision and mission of the Commission.', 'href' => self::href(['name' => 'about'])],
                    ['label' => __('messages.nav.message_sg'), 'description' => 'A welcome from the Chairperson of the Commission.', 'href' => self::href(['name' => 'about.secretary-general'])],
                    ['label' => __('messages.nav.governance'), 'description' => 'How the Commission is organised and how the Secretariat works.', 'href' => self::href(['name' => 'about.governance'])],
                ],
            ],
            [
                'label' => __('messages.nav.programmes'),
                'href' => self::href(['name' => 'programmes.index']),
                'columns' => $sectorColumns,
                'feature' => [
                    'label' => __('messages.ui.featured_initiative'),
                    'title' => 'O3 PLUS Phase II',
                    'description' => 'Supporting student health and well-being across 52 higher and tertiary education institutions, 2026–2029.',
                    'href' => self::href(['name' => 'programmes.programme', 'params' => ['sector' => 'education', 'programme' => 'o3-plus']]),
                ],
            ],
            [
                'label' => __('messages.nav.unesco_in_zimbabwe'),
                'href' => self::href(['name' => 'heritage.index']),
                'secondary' => true,
                'children' => $heritageChildren,
            ],
            [
                'label' => __('messages.nav.resources'),
                'href' => self::href(['name' => 'publications.index']),
                'children' => [
                    ['label' => __('messages.nav.publications'), 'description' => 'Reports, policies, guidelines and UNESCO publications.', 'href' => self::href(['name' => 'publications.index'])],
                    ['label' => __('messages.nav.media_centre'), 'description' => 'Photographs, videos, speeches and press materials.', 'href' => self::href(['name' => 'media'])],
                    ['label' => __('messages.nav.partnerships'), 'description' => 'Working with Government, institutions, media and communities.', 'href' => self::href(['name' => 'partnerships'])],
                ],
            ],
            [
                'label' => __('messages.nav.news_events'),
                'href' => self::href(['name' => 'news.index']),
                'active_prefixes' => ['news.', 'events.'],
                'children' => [
                    ['label' => __('messages.nav.news'), 'description' => 'Updates from the Commission and UNESCO programmes.', 'href' => self::href(['name' => 'news.index'])],
                    ['label' => __('messages.nav.events'), 'description' => 'Meetings, workshops, conferences and UNESCO international days.', 'href' => self::href(['name' => 'events.index'])],
                ],
            ],
            [
                'label' => __('messages.nav.opportunities'),
                'href' => self::href(['name' => 'opportunities']),
            ],
            [
                'label' => __('messages.nav.contact'),
                'href' => self::href(['name' => 'contact']),
            ],
        ];
    }

    /**
     * Sibling links for the section a page belongs to. Powers the animated
     * section navigation that sits under every interior page header.
     *
     * @return array<int, array{label: string, href: ?string}>
     */
    public static function sectionNav(?string $routeName = null): array
    {
        $routeName ??= request()->route()?->getName();
        $section = $routeName ? explode('.', $routeName)[0] : null;

        $newsPair = [
            ['label' => __('messages.nav.news'), 'href' => self::href(['name' => 'news.index'])],
            ['label' => __('messages.nav.events'), 'href' => self::href(['name' => 'events.index'])],
        ];

        $resources = [
            ['label' => __('messages.nav.publications'), 'href' => self::href(['name' => 'publications.index'])],
            ['label' => __('messages.nav.media_centre'), 'href' => self::href(['name' => 'media'])],
            ['label' => __('messages.nav.partnerships'), 'href' => self::href(['name' => 'partnerships'])],
        ];

        return match ($section) {
            'about' => [
                ['label' => __('messages.nav.about'), 'href' => self::href(['name' => 'about'])],
                ['label' => __('messages.nav.message_sg'), 'href' => self::href(['name' => 'about.secretary-general'])],
                ['label' => __('messages.nav.governance'), 'href' => self::href(['name' => 'about.governance'])],
            ],
            'programmes' => array_merge(
                [[
                    'label' => __('messages.nav.programmes'),
                    'href' => self::href(['name' => 'programmes.index']),
                ]],
                array_map(fn ($sector) => [
                    'label' => $sector['name'],
                    'href' => self::href(['name' => 'programmes.sector', 'params' => ['sector' => $sector['slug']]]),
                ], array_values(self::sectors())),
            ),
            'heritage' => array_merge(
                [[
                    'label' => __('messages.ui.overview'),
                    'href' => self::href(['name' => 'heritage.index']),
                ]],
                array_map(fn ($collection) => [
                    'label' => $collection['label'],
                    'href' => self::href(['name' => 'heritage.collection', 'params' => ['collection' => $collection['slug']]]),
                ], array_values(array_filter(self::collections(), fn ($c) => ! empty($c['items'])))),
                [[
                    'label' => __('messages.nav.conventions'),
                    'href' => self::href(['name' => 'heritage.conventions']),
                ]],
            ),
            'news', 'events' => $newsPair,
            'publications', 'media', 'partnerships' => $resources,
            default => [],
        };
    }

    /**
     * Header photograph for the current page.
     *
     * Resolved from the first segment of the route name, with sector pages
     * preferring their own photograph (optimised copy when one exists).
     */
    public static function headerImage(?string $routeName = null): ?string
    {
        $routeName ??= request()->route()?->getName();
        $map = self::content()['media']['page_headers'] ?? [];

        if ($routeName) {
            $section = explode('.', $routeName)[0];

            if ($section === 'programmes' && ($slug = request()->route('sector'))) {
                $sector = self::sector($slug);

                if ($sector && ! empty($sector['image'])) {
                    $optimised = 'images/headers/'.basename($sector['image']);

                    return file_exists(public_path($optimised)) ? $optimised : $sector['image'];
                }
            }

            if (! empty($map[$section])) {
                return $map[$section];
            }
        }

        return $map['default'] ?? null;
    }

    /**
     * Items flagged `secondary` are shown in the utility strip rather than the
     * primary pill navigation.
     *
     * @return array<int, array>
     */
    public static function secondaryNavigation(): array
    {
        return array_values(array_filter(self::navigation(), fn ($item) => ! empty($item['secondary'])));
    }

    /**
     * Compact footer navigation — a short, summarised set of links.
     *
     * @return array<int, array{label: string, href: ?string}>
     */
    public static function footerNavigation(): array
    {
        return [
            ['label' => __('messages.nav.programmes'), 'href' => self::href(['name' => 'programmes.index'])],
            ['label' => __('messages.nav.unesco_in_zimbabwe'), 'href' => self::href(['name' => 'heritage.index'])],
            ['label' => __('messages.nav.news_events'), 'href' => self::href(['name' => 'news.index'])],
            ['label' => __('messages.nav.publications'), 'href' => self::href(['name' => 'publications.index'])],
            ['label' => __('messages.nav.notices'), 'href' => self::href(['name' => 'notices.index'])],
            ['label' => __('messages.nav.opportunities'), 'href' => self::href(['name' => 'opportunities'])],
            ['label' => __('messages.nav.contact'), 'href' => self::href(['name' => 'contact'])],
        ];
    }

    /* ---------------------------------------------------------------------
       Search
       --------------------------------------------------------------------- */

    /** Flatten content blocks into a single searchable string. */
    public static function blocksToText(?array $blocks): string
    {
        if (! $blocks) {
            return '';
        }

        $parts = [];

        foreach ($blocks as $block) {
            $parts[] = $block['heading'] ?? '';
            $parts[] = $block['lead'] ?? '';
            $parts[] = strip_tags($block['html'] ?? '');
            foreach ($block['body'] ?? [] as $paragraph) {
                $parts[] = $paragraph;
            }
            foreach ($block['items'] ?? [] as $item) {
                $parts[] = is_array($item) ? implode(' ', $item) : $item;
            }
        }

        return trim(preg_replace('/\s+/', ' ', implode(' ', array_filter($parts))));
    }

    /**
     * A flat, searchable index of the whole institutional site.
     *
     * @return array<int, array{title: string, kind: string, excerpt: string, href: ?string, text: string}>
     */
    public static function searchIndex(): array
    {
        $index = [];

        $add = function (string $title, string $kind, string $excerpt, ?string $href, string ...$text) use (&$index) {
            $title = __($title);
            $kind = __($kind);
            $t = trim(preg_replace('/\s+/', ' ', implode(' ', array_filter($text))));
            if ($t === '') {
                return;
            }
            $index[] = [
                'title' => $title,
                'kind' => $kind,
                'excerpt' => $excerpt,
                'href' => $href,
                'text' => mb_strtolower(Str::ascii($title.' '.$kind.' '.$t)),
            ];
        };

        $about = self::content()['about'] ?? [];

        $add('About ZIMNATCOM', 'Page', $about['lead'] ?? '', self::href(['name' => 'about']),
            $about['lead'] ?? '', implode(' ', $about['body'] ?? []), $about['mandate'] ?? '', implode(' ', $about['functions'] ?? []),
            $about['lead'] ?? '');

        $add('Message from the Chairperson', 'Page', $about['secretary_general']['title'] ?? '', self::href(['name' => 'about.secretary-general']),
            implode(' ', $about['secretary_general']['body'] ?? []), 'Chairperson message');

        $add('Governance and Secretariat', 'Page', $about['governance']['lead'] ?? '', self::href(['name' => 'about.governance']),
            implode(' ', $about['governance']['body'] ?? []), implode(' ', $about['secretariat']['body'] ?? []), implode(' ', $about['secretariat']['areas'] ?? []), 'governance secretariat');

        foreach (self::sectors() as $sector) {
            $add($sector['name'], 'Area of Competence', $sector['card'] ?? '',
                self::href(['name' => 'programmes.sector', 'params' => ['sector' => $sector['slug']]]),
                implode(' ', $sector['intro'] ?? []), implode(' ', $sector['priority_areas'] ?? []),
                implode(' ', array_map(fn ($programme) => ($programme['name'] ?? '').' '.($programme['summary'] ?? ''), $sector['programmes'] ?? [])));

            foreach ($sector['programmes'] as $programme) {
                $add($programme['name'], 'Programme — '.$sector['name'], $programme['summary'] ?? '',
                    self::href(['name' => 'programmes.programme', 'params' => ['sector' => $sector['slug'], 'programme' => $programme['slug']]]),
                    $programme['abbr'] ?? '', $programme['kind'] ?? '', $programme['summary'] ?? '', self::blocksToText($programme['blocks'] ?? []));
            }
        }

        $home = self::content()['home'] ?? [];
        $hero = $home['hero'] ?? [];
        $add('Homepage banner', 'Home', $hero['lead'] ?? $hero['title'] ?? '', self::href(['name' => 'home']),
            $hero['banner'] ?? '', $hero['eyebrow'] ?? '', $hero['title'] ?? '', $hero['lead'] ?? '', $hero['supporting'] ?? '');
        foreach ($home['featured']['items'] ?? [] as $item) {
            $add($item['title'] ?? 'Featured item', 'Featured content', $item['excerpt'] ?? $item['description'] ?? '', $item['href'] ?? self::href(['name' => 'home']),
                $item['title'] ?? '', $item['excerpt'] ?? '', $item['description'] ?? '');
        }
        foreach (self::content()['notices']['items'] ?? [] as $item) {
            $add($item['title'] ?? 'Notice', 'Notice', $item['body'] ?? $item['description'] ?? '', self::href(['name' => 'home']),
                $item['title'] ?? '', $item['body'] ?? '', $item['description'] ?? '');
        }

        foreach (self::collections() as $collection) {
            foreach ($collection['items'] as $item) {
                $add($item['name'], $collection['label'], $item['summary'] ?? '',
                    self::href(['name' => 'heritage.show', 'params' => ['collection' => $collection['slug'], 'slug' => $item['slug']]]),
                    $item['type'] ?? '', $item['location'] ?? '', $item['summary'] ?? '', self::blocksToText($item['blocks'] ?? []));
            }
        }

        $heritage = self::content()['heritage'] ?? [];
        $add('UNESCO in Zimbabwe', 'Page', $heritage['lead'] ?? '', self::href(['name' => 'heritage.index']),
            $heritage['lead'] ?? '', $heritage['body'] ?? '');

        foreach (self::collections() as $collection) {
            $add($collection['label'], 'UNESCO in Zimbabwe', $collection['summary'] ?? '',
                $collection['items'] ?? []
                    ? self::href(['name' => 'heritage.collection', 'params' => ['collection' => $collection['slug']]])
                    : self::href(['name' => $collection['index_route'], 'params' => $collection['index_params'] ?? []]),
                $collection['summary'] ?? '', $collection['convention'] ?? '');
        }

        $conventions = self::content()['conventions'] ?? [];
        $add('Conventions and Normative Instruments', 'Page', $conventions['lead'] ?? '', self::href(['name' => 'heritage.conventions']),
            $conventions['lead'] ?? '', implode(' ', array_map(fn ($a) => $a['name'].' '.($a['description'] ?? ''), $conventions['areas'] ?? [])));

        $opportunities = self::content()['opportunities'] ?? [];
        $add('Opportunities', 'Page', $opportunities['lead'] ?? '', self::href(['name' => 'opportunities']),
            $opportunities['lead'] ?? '', $opportunities['body'] ?? '', implode(' ', $opportunities['types'] ?? []), implode(' ', $opportunities['applying'] ?? []));

        $media = self::content()['media'] ?? [];
        $add('Media Centre', 'Page', $media['lead'] ?? '', self::href(['name' => 'media']),
            $media['lead'] ?? '', implode(' ', $media['photo_categories'] ?? []), implode(' ', $media['video_categories'] ?? []));

        $partnerships = self::content()['partnerships'] ?? [];
        $add('Partnerships', 'Page', $partnerships['lead'] ?? '', self::href(['name' => 'partnerships']),
            $partnerships['lead'] ?? '', implode(' ', $partnerships['body'] ?? []), implode(' ', $partnerships['areas'] ?? []));

        $news = self::content()['news'] ?? [];
        $add('News', 'Page', $news['lead'] ?? '', self::href(['name' => 'news.index']),
            $news['lead'] ?? '', $news['body'] ?? '', implode(' ', $news['categories'] ?? []));

        foreach (Article::published()->latest('published_at')->limit(100)->get() as $article) {
            $title = (string) ($article->getTranslation('title', app()->getLocale(), false) ?: $article->getTranslation('title', 'en', false));
            $excerpt = (string) ($article->getTranslation('excerpt', app()->getLocale(), false) ?: $article->getTranslation('excerpt', 'en', false));
            $body = strip_tags((string) ($article->getTranslation('content', app()->getLocale(), false) ?: $article->getTranslation('content', 'en', false)));
            $add($title, ucfirst(str_replace('_', ' ', $article->category ?? 'news')), $excerpt,
                self::href(['name' => 'news.show', 'params' => ['slug' => $article->slug]]), $excerpt, $body);
        }

        $events = self::content()['events'] ?? [];
        $add('Events', 'Page', $events['lead'] ?? '', self::href(['name' => 'events.index']),
            $events['lead'] ?? '', implode(' ', $events['fields'] ?? []));

        $publications = self::content()['publications'] ?? [];
        $add('Publications and Resources', 'Page', $publications['lead'] ?? '', self::href(['name' => 'publications.index']),
            $publications['lead'] ?? '', implode(' ', $publications['types'] ?? []));

        $add('Contact the Commission', 'Page',
            'Postal and physical addresses of the Zimbabwe National Commission for UNESCO.', self::href(['name' => 'contact']),
            implode(' ', self::content()['contact']['postal'] ?? []), implode(' ', self::content()['contact']['physical'] ?? []),
            self::content()['contact']['general_note'] ?? '');

        return $index;
    }

    /**
     * Ranked search over institutional site content.
     *
     * @return array<int, array>
     */
    public static function search(string $query, int $limit = 40): array
    {
        $query = trim($query);

        if (mb_strlen($query) < 2) {
            return [];
        }

        $terms = preg_split('/\s+/', mb_strtolower(Str::ascii($query)), -1, PREG_SPLIT_NO_EMPTY);

        $results = [];

        foreach (self::searchIndex() as $entry) {
            $score = 0;
            $matchedAll = true;

            foreach ($terms as $term) {
                $position = mb_strpos($entry['text'], $term);

                if ($position === false) {
                    $matchedAll = false;
                    break;
                }

                // Title hits rank highest, earlier hits beat later hits.
                if (mb_stripos(Str::ascii($entry['title']), $term) !== false) {
                    $score += 100;
                }
                $score += max(0, 30 - (int) ($position / 40));
            }

            if (! $matchedAll) {
                continue;
            }

            $entry['score'] = $score;
            $results[] = $entry;
        }

        usort($results, fn ($a, $b) => $b['score'] <=> $a['score']);

        return array_slice($results, 0, $limit);
    }

    /** Return relevant excerpts only from the website's own published content. */
    public static function answer(string $question): ?array
    {
        $stopWords = ['about', 'after', 'also', 'and', 'are', 'can', 'for', 'from', 'has', 'have', 'how', 'into', 'its', 'not', 'our', 'the', 'their', 'there', 'this', 'that', 'what', 'when', 'where', 'which', 'who', 'why', 'with', 'would', 'you', 'your', 'les', 'des', 'une', 'dans', 'pour', 'qui', 'que', 'quoi', 'comment', 'est', 'sont', 'sur', 'avec', 'quels', 'quelles', 'quel', 'quelle', 'vous', 'nous', 'proposez', 'existe', 'existent', 'savoir'];
        $terms = array_values(array_filter(
            preg_split('/[^\pL\pN]+/u', mb_strtolower(Str::ascii(trim($question))), -1, PREG_SPLIT_NO_EMPTY) ?: [],
            fn (string $term) => mb_strlen($term) >= 3 && ! in_array($term, $stopWords, true),
        ));
        if ($terms === []) {
            return null;
        }

        $matches = [];
        foreach (self::searchIndex() as $entry) {
            $score = 0;
            $matchedAllTerms = true;
            foreach ($terms as $term) {
                if (! str_contains($entry['text'], $term)) {
                    $matchedAllTerms = false;
                    break;
                }
                $score += mb_stripos(Str::ascii($entry['title']), $term) !== false ? 10 : 1;
            }
            if ($matchedAllTerms && $score > 0 && ! empty($entry['excerpt'])) {
                $entry['score'] = $score;
                $matches[] = $entry;
            }
        }
        usort($matches, fn ($a, $b) => ($b['score'] <=> $a['score']) ?: (mb_strlen($a['title']) <=> mb_strlen($b['title'])));
        if (($matches[0]['score'] ?? 0) < 2) {
            return null;
        }

        $sources = array_map(fn ($entry) => [
            'title' => $entry['title'],
            'excerpt' => $entry['excerpt'],
            'url' => $entry['href'],
        ], array_slice($matches, 0, 3));

        return [
            'answer' => implode(' ', array_column(array_slice($sources, 0, 2), 'excerpt')),
            'sources' => $sources,
        ];
    }
}
