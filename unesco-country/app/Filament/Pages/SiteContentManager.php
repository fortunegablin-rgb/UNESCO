<?php

namespace App\Filament\Pages;

use App\Support\Site;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\WithFileUploads;

class SiteContentManager extends Page
{
    protected static bool $shouldRegisterNavigation = false;

    use WithFileUploads;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-pencil-square';

    protected static string|\UnitEnum|null $navigationGroup = 'Website';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Website content';

    protected static ?string $title = 'Website content manager';

    protected string $view = 'filament.pages.site-content-manager';

    public string $locale = 'en';

    public array $data = [];

    #[Locked]
    public array $imageRows = [];

    #[Locked]
    public array $imageSections = [];

    public array $imageUploads = [];

    public $headerFlagVideoUpload = null;

    public $chairpersonPhotoUpload = null;

    public array $leadershipPhotoUploads = [];

    public array $bannerImageUploads = [];

    public array $heroSlideUploads = [];

    public array $galleryPhotoUploads = [];

    public array $galleryVideoUploads = [];

    public function mount(): void
    {
        $content = Site::content($this->locale);
        $this->data = [
            'hero' => $content['home']['hero'] ?? [],
            'flag_video_path' => $content['media']['flag_video'] ?? 'videos/zim-flag-wash.mp4',
            'hero_images' => $this->editorRows($content['media']['hero_images'] ?? [], 'image'),
            'hero_slides' => $this->editorRows($content['media']['hero_slides'] ?? [], 'video'),
            'notices_heading' => $content['notices']['heading'] ?? '',
            'notices_lead' => $content['notices']['lead'] ?? '',
            'notices_empty' => $content['notices']['empty'] ?? '',
            'ticker_speed' => (int) ($content['home']['ticker_speed'] ?? 46),
            'notices' => $this->editorRows($content['notices']['items'] ?? [], 'notice'),
            'leadership' => $this->editorRows($content['about']['leadership'] ?? [], 'person'),
            'chairperson' => $content['about']['chairperson'] ?? [],
            'chair_message' => $content['about']['secretary_general'] ?? [],
            'chair_message_body' => implode("\n\n", $content['about']['secretary_general']['body'] ?? []),
            'media' => $content['media'] ?? [],
            'gallery_photos' => $this->editorRows($content['media']['gallery_photos'] ?? [], 'photo'),
            'gallery_videos' => $this->editorRows($content['media']['gallery_videos'] ?? [], 'video'),
            'chatbot_enabled' => (bool) ($content['chatbot']['enabled'] ?? false),
            'about_intro' => $content['about']['lead'] ?? '',
            'about_body' => implode("\n\n", $content['about']['body'] ?? []),
            'areas' => collect($content['sectors'] ?? [])->map(fn (array $sector) => ['name' => $sector['name'], 'intro' => implode("\n\n", $sector['intro'] ?? [])])->all(),
        ];

        $this->loadImageRows();
    }

    public function updatedLocale(): void
    {
        abort_unless(in_array($this->locale, ['en', 'fr'], true), 422);
        $this->resetValidation();
        $this->reset(['imageUploads', 'galleryPhotoUploads', 'galleryVideoUploads', 'headerFlagVideoUpload', 'chairpersonPhotoUpload', 'leadershipPhotoUploads', 'bannerImageUploads', 'heroSlideUploads']);
        $this->mount();
    }

    public function save(): void
    {
        $this->validate([
            'locale' => ['required', 'in:en,fr'],
            'headerFlagVideoUpload' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:51200'],
            'chairpersonPhotoUpload' => ['nullable', 'image', 'max:15360'],
            'leadershipPhotoUploads.*' => ['nullable', 'image', 'max:15360'],
            'bannerImageUploads.*' => ['nullable', 'image', 'max:15360'],
            'heroSlideUploads.*' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:51200'],
            'data.notices.*.title' => ['nullable', 'string', 'max:180'],
            'data.notices.*.date' => ['nullable', 'date'],
            'data.notices.*.body' => ['nullable', 'string', 'max:3000'],
            'data.leadership.*.name' => ['nullable', 'string', 'max:180'],
            'data.leadership.*.role' => ['nullable', 'string', 'max:180'],
            'data.leadership.*.photo' => ['nullable', 'string', 'max:500'],
            'data.hero_images.*.src' => ['nullable', 'string', 'max:500'],
            'data.hero_slides.*.src' => ['nullable', 'string', 'max:500'],
            'data.gallery_photos.*.src' => ['nullable', 'string', 'max:500'],
            'data.gallery_videos.*.src' => ['nullable', 'string', 'max:500'],
            'data.about_intro' => ['nullable', 'string', 'max:3000'],
            'data.about_body' => ['nullable', 'string', 'max:12000'],
            'data.areas.*.intro' => ['nullable', 'string', 'max:6000'],

            'galleryPhotoUploads.*' => ['nullable', 'image', 'max:15360'],
            'galleryVideoUploads.*' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:51200'],
            'imageUploads.*' => ['nullable', 'image', 'max:15360'],
            'data.hero.banner' => ['nullable', 'string', 'max:180'],
            'data.hero.eyebrow' => ['nullable', 'string', 'max:180'],
            'data.hero.title' => ['nullable', 'string', 'max:255'],
            'data.hero.lead' => ['nullable', 'string', 'max:3000'],
            'data.hero.supporting' => ['nullable', 'string', 'max:2000'],
            'data.notices_heading' => ['nullable', 'string', 'max:180'],
            'data.notices_lead' => ['nullable', 'string', 'max:2000'],
            'data.notices_empty' => ['nullable', 'string', 'max:500'],
            'data.chatbot_enabled' => ['boolean'],
            'data.ticker_speed' => ['required', 'integer', 'min:20', 'max:120'],
        ]);

        $notices = $this->cleanRows($this->data['notices'] ?? [], ['title', 'date', 'body', 'url', 'id', 'draft', 'published', 'expires_at', 'in_banner', 'in_ticker']);
        $leadership = $this->cleanRows($this->data['leadership'] ?? [], ['name', 'role', 'photo', 'focus', 'note']);
        $heroImages = $this->cleanRows($this->data['hero_images'] ?? [], ['type', 'src', 'caption']);
        foreach ($this->bannerImageUploads as $upload) {
            if (! $upload) {
                continue;
            }
            $directory = public_path('images/banner');
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            $filename = 'banner-'.Str::uuid().'.'.$upload->extension();
            if (! copy($upload->getRealPath(), $directory.DIRECTORY_SEPARATOR.$filename)) {
                throw new \RuntimeException('Could not save the uploaded file.');
            }
            $heroImages[] = ['type' => 'image', 'src' => 'images/banner/'.$filename, 'caption' => pathinfo($upload->getClientOriginalName(), PATHINFO_FILENAME)];
        }
        $heroSlides = $this->cleanRows($this->data['hero_slides'] ?? [], ['type', 'src', 'poster', 'caption']);
        foreach ($this->heroSlideUploads as $upload) {
            if (! $upload) {
                continue;
            }
            $directory = public_path('videos/clips');
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            $filename = 'admin-'.Str::uuid().'.'.$upload->extension();
            if (! copy($upload->getRealPath(), $directory.DIRECTORY_SEPARATOR.$filename)) {
                throw new \RuntimeException('Could not save the uploaded file.');
            }
            $heroSlides[] = ['type' => 'video', 'src' => 'videos/clips/'.$filename, 'caption' => pathinfo($upload->getClientOriginalName(), PATHINFO_FILENAME)];
        }
        $galleryPhotos = $this->cleanRows($this->data['gallery_photos'] ?? [], ['title', 'src', 'caption', 'alt']);
        $galleryVideos = $this->cleanRows($this->data['gallery_videos'] ?? [], ['title', 'src', 'caption']);
        foreach ($this->galleryPhotoUploads as $upload) {
            if (! $upload) {
                continue;
            }
            $directory = public_path('images/gallery');
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            $filename = 'photo-'.Str::uuid().'.'.$upload->extension();
            if (! copy($upload->getRealPath(), $directory.DIRECTORY_SEPARATOR.$filename)) {
                throw new \RuntimeException('Could not save the uploaded file.');
            }
            $galleryPhotos[] = ['title' => pathinfo($upload->getClientOriginalName(), PATHINFO_FILENAME), 'src' => 'images/gallery/'.$filename, 'caption' => ''];
        }
        foreach ($this->galleryVideoUploads as $upload) {
            if (! $upload) {
                continue;
            }
            $directory = public_path('videos/gallery');
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            $filename = 'video-'.Str::uuid().'.'.$upload->extension();
            if (! copy($upload->getRealPath(), $directory.DIRECTORY_SEPARATOR.$filename)) {
                throw new \RuntimeException('Could not save the uploaded file.');
            }
            $galleryVideos[] = ['title' => pathinfo($upload->getClientOriginalName(), PATHINFO_FILENAME), 'src' => 'videos/gallery/'.$filename, 'caption' => ''];
        }
        $overrides = Site::contentOverrides($this->locale);
        $overrides['home']['hero'] = $this->data['hero'] ?? [];
        $overrides['home']['ticker_speed'] = (int) ($this->data['ticker_speed'] ?? 46);
        $overrides['notices'] = [
            'heading' => $this->data['notices_heading'] ?? '',
            'lead' => $this->data['notices_lead'] ?? '',
            'empty' => $this->data['notices_empty'] ?? '',
            'items' => $notices,
        ];
        $overrides['about']['lead'] = trim((string) ($this->data['about_intro'] ?? ''));
        $overrides['about']['body'] = $this->paragraphs($this->data['about_body'] ?? '');
        foreach (Site::sectors() as $slug => $sector) {
            $overrides['sectors'][$slug]['intro'] = $this->paragraphs((string) ($this->data['areas'][$slug]['intro'] ?? implode("\n\n", $sector['intro'] ?? [])));
        }
        foreach ($this->leadershipPhotoUploads as $index => $upload) {
            if (! $upload || ! isset($leadership[$index])) {
                continue;
            }
            $leadership[$index]['photo'] = $this->storePublicImage($upload, 'leader');
        }
        $overrides['about']['leadership'] = $leadership;
        $chairperson = $this->data['chairperson'] ?? [];
        if ($this->chairpersonPhotoUpload) {
            $chairperson['photo'] = $this->storePublicImage($this->chairpersonPhotoUpload, 'chairperson');
        }
        $overrides['about']['chairperson'] = $chairperson;
        $chairMessage = $this->data['chair_message'] ?? [];
        $chairMessage['body'] = array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', (string) ($this->data['chair_message_body'] ?? '')) ?: [])));
        $overrides['about']['secretary_general'] = $chairMessage;
        $overrides['media']['flag_video'] = trim((string) ($this->data['flag_video_path'] ?? 'videos/zim-flag-wash.mp4'));
        if ($this->headerFlagVideoUpload) {
            $directory = public_path('videos');
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            $filename = 'header-flag-'.Str::uuid().'.'.$this->headerFlagVideoUpload->extension();
            if (! copy($this->headerFlagVideoUpload->getRealPath(), $directory.DIRECTORY_SEPARATOR.$filename)) {
                throw new \RuntimeException('Could not save the uploaded video.');
            }
            $overrides['media']['flag_video'] = 'videos/'.$filename;
        }
        $overrides['media']['hero_images'] = $heroImages;
        $overrides['media']['hero_slides'] = $heroSlides;
        $overrides['media']['gallery_photos'] = $galleryPhotos;
        $overrides['media']['gallery_videos'] = $galleryVideos;
        $overrides['chatbot']['enabled'] = (bool) ($this->data['chatbot_enabled'] ?? false);
        Site::saveContentOverrides($overrides, $this->locale);

        $this->saveImageReplacements();
        $this->imageUploads = [];
        $this->galleryPhotoUploads = [];
        $this->galleryVideoUploads = [];
        $this->headerFlagVideoUpload = null;
        $this->chairpersonPhotoUpload = null;
        $this->leadershipPhotoUploads = [];
        $this->bannerImageUploads = [];
        $this->heroSlideUploads = [];
        $this->mount();

        Notification::make()->title('Website content saved')->success()->send();
    }

    private function loadImageRows(): void
    {
        $overrides = Site::imageOverrides();
        $this->imageRows = [];
        $this->imageSections = [];
        $homepageImages = $this->homepageImagePaths();

        foreach (Site::imageInventory() as $path) {
            if (! preg_match('/\\.(?:jpe?g|png|webp|gif|svg)$/i', $path)) {
                continue;
            }

            $index = count($this->imageRows);
            $section = $this->imageSection($path, isset($homepageImages[$path]));
            $this->imageRows[$index] = [
                'path' => $path,
                'label' => $this->imageLabel($path),
                'preview' => Site::image($path),
                'replacement' => $overrides[$path] ?? '',
                'section' => $section,
            ];
            $this->imageSections[$section][] = $index;
        }

        ksort($this->imageSections, SORT_NATURAL | SORT_FLAG_CASE);
        foreach ($this->imageSections as &$indexes) {
            usort($indexes, fn (int $left, int $right) => strnatcasecmp($this->imageRows[$left]['label'], $this->imageRows[$right]['label']));
        }
        unset($indexes);
    }

    private function homepageImagePaths(): array
    {
        $paths = array_fill_keys([
            'images/great-zim-view.jpg',
            'images/news/science-partnership.jpg',
            'images/news/digital-education.jpg',
            'images/news/heritage-conference.jpg',
            'images/programme-science.jpg',
        ], true);
        $content = Site::content();

        foreach (($content['media']['hero_images'] ?? []) as $image) {
            foreach (['src', 'poster'] as $field) {
                if (! empty($image[$field]) && preg_match('/\\.(?:jpe?g|png|webp|gif|svg)$/i', $image[$field])) {
                    $paths[$image[$field]] = true;
                }
            }
        }
        foreach (($content['home']['featured'] ?? []) as $featured) {
            if (! empty($featured['image'])) {
                $paths[$featured['image']] = true;
            }
        }

        return $paths;
    }

    private function imageSection(string $path, bool $usedOnHomepage = false): string
    {
        $path = strtolower($path);

        return match (true) {
            str_contains($path, 'logo'), str_contains($path, 'icon') => 'Site-wide — logos and identity',
            $usedOnHomepage => 'Homepage — banner, services and featured images',
            str_contains($path, '/leadership/') => 'About — leadership portraits',
            str_contains($path, 'headers/about') => 'About — page banner',
            str_contains($path, 'headers/programme'), str_contains($path, 'programme-') => 'Programmes — area pages',
            str_contains($path, 'headers/news'), str_contains($path, '/news/') => 'News — stories and page banner',
            str_contains($path, 'great-zim'), str_contains($path, 'great-zimbabwe') => 'Homepage — heritage feature',
            str_contains($path, 'about-section') => 'About — page content',
            str_contains($path, 'cta-section') => 'Shared — call-to-action section',
            str_contains($path, 'hero-bg') => 'Search — page banner',
            default => 'Other website pictures',
        };
    }

    private function saveImageReplacements(?int $onlyIndex = null): void
    {
        $overrides = Site::imageOverrides();

        foreach ($this->imageUploads as $index => $upload) {
            if ($onlyIndex !== null && $index !== $onlyIndex) {
                continue;
            }
            if (! $upload || ! isset($this->imageRows[$index]['path'])) {
                continue;
            }

            $relativePath = $this->storePublicImage($upload, 'image');
            $original = $this->imageRows[$index]['path'];
            $overrides[$original] = $relativePath;
            $this->imageRows[$index]['replacement'] = $overrides[$original];
            $this->imageRows[$index]['preview'] = asset($relativePath);
            unset($this->imageUploads[$index]);
        }

        Site::saveImageOverrides($overrides);
    }

    private function storePublicImage(UploadedFile $upload, string $prefix): string
    {
        $directory = public_path('images/site-uploads');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = $prefix.'-'.Str::uuid().'.'.$upload->extension();
        if (! copy($upload->getRealPath(), $directory.DIRECTORY_SEPARATOR.$filename)) {
            throw new \RuntimeException('Could not save the uploaded picture.');
        }

        return 'images/site-uploads/'.$filename;
    }

    public function replaceImage(int $index): void
    {
        abort_unless(isset($this->imageRows[$index]), 404);
        abort_unless(isset($this->imageUploads[$index]), 422, 'Choose a picture first.');
        $this->validate(["imageUploads.{$index}" => ['required', 'image', 'max:15360']]);

        $this->saveImageReplacements($index);
        Notification::make()->title('Website picture replaced')->success()->send();
    }

    private function imageLabel(string $path): string
    {
        $parts = explode('/', preg_replace('/\\.[^.]+$/', '', $path));
        $parts = array_values(array_filter(array_map(fn (string $part) => Str::headline($part), $parts), fn (string $part) => ! in_array(strtolower($part), ['images', 'image', 'videos'], true)));

        return implode(' — ', $parts) ?: 'Website picture';
    }

    public function clearImageOverride(int $index): void
    {
        abort_unless(isset($this->imageRows[$index]), 404);

        $overrides = Site::imageOverrides();
        unset($overrides[$this->imageRows[$index]['path']]);
        Site::saveImageOverrides($overrides);
        $this->imageRows[$index]['replacement'] = '';
        $this->imageRows[$index]['preview'] = Site::image($this->imageRows[$index]['path']);
        unset($this->imageUploads[$index]);
        Notification::make()->title('Original picture restored')->success()->send();
    }

    public function addRow(string $group): void
    {
        $templates = [
            'notices' => ['title' => '', 'date' => '', 'body' => '', 'url' => ''],
            'leadership' => ['name' => '', 'role' => '', 'photo' => '', 'focus' => '50% 20%', 'note' => ''],
            'hero_images' => ['type' => 'image', 'src' => '', 'caption' => ''],
            'hero_slides' => ['type' => 'video', 'src' => '', 'poster' => '', 'caption' => ''],
            'gallery_photos' => ['title' => '', 'src' => '', 'caption' => '', 'alt' => ''],
            'gallery_videos' => ['title' => '', 'src' => '', 'caption' => ''],
        ];
        abort_unless(isset($templates[$group]), 404);
        $this->data[$group][] = $templates[$group];
    }

    public function removeRow(string $group, int $index): void
    {
        abort_unless(in_array($group, ['notices', 'leadership', 'hero_images', 'hero_slides', 'gallery_photos', 'gallery_videos'], true), 404);
        unset($this->data[$group][$index]);
        if ($group === 'leadership') {
            unset($this->leadershipPhotoUploads[$index]);
            $remaining = [];
            foreach (array_keys($this->data[$group]) as $newIndex => $oldIndex) {
                if (isset($this->leadershipPhotoUploads[$oldIndex])) {
                    $remaining[$newIndex] = $this->leadershipPhotoUploads[$oldIndex];
                }
            }
            $this->leadershipPhotoUploads = $remaining;
        }
        $this->data[$group] = array_values($this->data[$group]);
    }

    private function editorRows(array $rows, string $type): array
    {
        return array_map(function (array $row) use ($type): array {
            if (in_array($type, ['image', 'video'], true)) {
                $row['type'] ??= $type;
            }

            return $row;
        }, $rows);
    }

    private function cleanRows(array $rows, array $fields): array
    {
        return array_values(array_filter(array_map(
            fn (array $row) => array_intersect_key($row, array_flip($fields)),
            $rows,
        ), fn (array $row) => collect(array_diff_key($row, array_flip(['type', 'focus'])))->contains(fn ($value) => filled($value))));
    }

    private function paragraphs(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', $text) ?: [])));
    }
}
