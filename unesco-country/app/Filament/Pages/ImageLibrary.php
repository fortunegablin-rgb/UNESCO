<?php

namespace App\Filament\Pages;

use App\Support\Site;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;

class ImageLibrary extends Page
{
    use WithFileUploads;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static string|\UnitEnum|null $navigationGroup = 'Media';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Image library';

    protected ?string $subheading = 'Find a picture, replace it wherever it is used, or upload an image for a banner, gallery or article.';

    protected string $view = 'filament.pages.image-library';

    public string $search = '';

    public array $uploads = [];

    public $newImage = null;

    public function images(): array
    {
        $overrides = Site::imageOverrides();

        return collect(Site::imageInventory())->filter(fn ($path) => preg_match('/\.(jpe?g|png|webp|gif|svg)$/i', $path))->filter(fn ($path) => $this->search === '' || str_contains(strtolower($path.' '.Str::headline(pathinfo($path, PATHINFO_FILENAME))), strtolower($this->search)))
            ->map(fn ($path) => ['path' => $path, 'key' => sha1($path), 'label' => Str::headline(pathinfo($path, PATHINFO_FILENAME)), 'preview' => Site::image($path), 'replaced' => isset($overrides[$path]), 'group' => str_contains($path, 'storage/') ? 'Uploaded images' : (str_contains($path, 'leadership') ? 'Leadership' : (str_contains($path, 'logo') || str_contains(strtolower($path), 'icon') ? 'Branding' : 'Website images'))])->values()->all();
    }

    public function upload(): void
    {
        $this->validate(['newImage' => ['required', 'image', 'max:15360']]);
        $name = Str::slug(pathinfo($this->newImage->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::uuid().'.'.$this->newImage->extension();
        $this->newImage->storeAs('site/library', $name, 'public');
        $this->newImage = null;
        Notification::make()->title('Image uploaded')->body('You can now choose it in the banner or gallery editor.')->success()->send();
    }

    public function replace(string $path): void
    {
        abort_unless(in_array($path, Site::imageInventory(), true), 404);
        $key = sha1($path);
        $this->validate(['uploads.'.$key => ['required', 'image', 'max:15360']]);
        $file = $this->uploads[$key];
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::uuid().'.'.$file->extension();
        $stored = $file->storeAs('site/replacements', $name, 'public');
        $overrides = Site::imageOverrides();
        $overrides[$path] = 'storage/'.$stored;
        Site::saveImageOverrides($overrides);
        unset($this->uploads[$key]);
        Notification::make()->title('Picture replaced')->body('The change applies wherever this picture is used.')->success()->send();
    }

    public function restore(string $path): void
    {
        abort_unless(in_array($path, Site::imageInventory(), true), 404);
        $overrides = Site::imageOverrides();
        unset($overrides[$path]);
        Site::saveImageOverrides($overrides);
        Notification::make()->title('Original picture restored')->success()->send();
    }
}
