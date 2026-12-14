<?php

namespace Tests\Feature;

use App\Filament\Pages\BannerEditor;
use App\Filament\Pages\GalleryEditor;
use App\Filament\Pages\ImageLibrary;
use App\Filament\Pages\NoticesEditor;
use App\Filament\Pages\PageContentEditor;
use App\Filament\Resources\AdvertisementResource\Pages\CreateAdvertisement;
use App\Models\Advertisement;
use App\Models\Article;
use App\Models\User;
use App\Support\Site;
use App\Support\WebsiteCms;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class WebsiteEditorsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    public function test_username_correction_preserves_the_existing_password_and_admin_account(): void
    {
        $admin = User::factory()->create(['username' => 'admi', 'is_admin' => true]);
        $passwordHash = $admin->password;
        $migration = require database_path('migrations/2026_12_13_000004_correct_admin_username.php');
        $migration->up();
        $this->assertSame('admin', $admin->fresh()->username);
        $this->assertSame($passwordHash, $admin->fresh()->password);
        $migration->up();
        $this->assertSame('admin', $admin->fresh()->username);
    }

    public function test_editor_routes_require_admin_access(): void
    {
        $urls = ['banner-editor', 'notices-editor', 'gallery-editor', 'page-content-editor', 'image-library', 'advertisements', 'advertisements/create'];
        foreach ($urls as $url) {
            $this->get('/admin/'.$url)->assertOk();
        }
        $this->actingAs(User::factory()->create(['is_admin' => false]));
        foreach ($urls as $url) {
            $this->get('/admin/'.$url)->assertForbidden();
        }
    }

    public function test_banner_saves_ordered_slides_and_public_copy(): void
    {
        Livewire::test(BannerEditor::class)->fillForm([
            'hero.banner' => 'Our living heritage', 'autoplay' => false, 'interval' => 12,
            'slides' => [['type' => 'image', 'src' => 'images/great-zim-view.jpg', 'caption' => 'Great Zimbabwe']],
        ])->call('save')->assertHasNoFormErrors();
        $this->assertSame('images/great-zim-view.jpg', WebsiteCms::bannerSlides()[0]['src']);
        $this->assertFalse(Site::content()['home']['banner_autoplay']);
        $this->get('/en')->assertOk()->assertSee('Our living heritage');
    }

    public function test_notices_respect_publication_expiry_and_surface_controls(): void
    {
        $item = ['title' => 'Open call', 'date' => today()->toDateString(), 'published' => true, 'in_banner' => true, 'in_ticker' => false];
        Livewire::test(NoticesEditor::class)->fillForm(['items' => [
            $item, array_merge($item, ['title' => 'Draft call', 'published' => false]),
            array_merge($item, ['title' => 'Future call', 'date' => today()->addDay()->toDateString()]),
            array_merge($item, ['title' => 'Expired call', 'date' => today()->subDays(3)->toDateString(), 'expires_at' => today()->subDay()->toDateString()]),
        ]])->call('save')->assertHasNoFormErrors();
        $this->assertSame(['Open call'], array_column(WebsiteCms::notices('banner'), 'title'));
        $this->assertSame([], WebsiteCms::notices('ticker'));
        $this->get('/en/notices')->assertOk()->assertSee('Open call')->assertDontSee('Draft call')->assertDontSee('Future call')->assertDontSee('Expired call');
        Livewire::test(NoticesEditor::class)->fillForm(['items' => [array_merge($item, ['url' => 'javascript:alert(1)'])]])->call('save')->assertHasFormErrors();
    }

    public function test_existing_notice_switches_save_immediately_and_can_be_turned_back_on(): void
    {
        Site::saveContentOverrides(['notices' => ['items' => [['id' => 'live-notice', 'title' => 'Community notice', 'draft' => false, 'published' => true, 'in_banner' => true, 'in_ticker' => true]]]]);
        $editor = Livewire::test(NoticesEditor::class);
        $key = array_key_first($editor->get('data.items'));
        $editor->set('data.items.'.$key.'.published', false)->assertHasNoErrors();
        $this->get('/en')->assertSee('There are no notices at present.')->assertDontSee('Community notice');
        $editor->set('data.items.'.$key.'.published', true)->assertHasNoErrors();
        $this->get('/en')->assertSee('Community notice');
        $olderTab = Livewire::test(NoticesEditor::class);
        $editor->set('data.notice_enabled', false);
        $olderTab->call('save')->assertHasNoFormErrors();
        $this->assertFalse(Site::content()['home']['notice_enabled']);
        $this->get('/en')->assertDontSee('class="hero-bulletin"', false)->assertSee('Community notice');
        $editor->set('data.notice_enabled', true);
        $this->assertTrue(Site::content()['home']['notice_enabled']);
        $this->get('/en')->assertSee('class="hero-bulletin"', false);
        $editor->set('data.items.'.$key.'.in_banner', false);
        $this->assertSame([], WebsiteCms::notices('banner'));
        $editor->set('data.items.'.$key.'.in_banner', true);
        $this->assertCount(1, WebsiteCms::notices('banner'));
        Livewire::test(NoticesEditor::class)->assertFormSet(['notice_enabled' => true]);
        $this->assertTrue(Site::content()['notices']['items'][0]['published']);
        $this->assertFalse(Site::content()['notices']['items'][0]['draft']);
    }

    public function test_gallery_uploads_and_hidden_items_are_applied_to_public_gallery(): void
    {
        Storage::fake('public');
        Livewire::test(GalleryEditor::class)->fillForm(['items' => [
            ['title' => 'Community exhibition', 'caption' => '', 'type' => 'image', 'upload' => [UploadedFile::fake()->image('exhibition.jpg')], 'published' => true],
            ['title' => 'Unreleased photo', 'type' => 'image', 'src' => 'images/great-zim-view.jpg', 'published' => false],
        ]])->call('save')->assertHasNoFormErrors();
        $photo = Site::content()['media']['gallery_photos'][0];
        Storage::disk('public')->assertExists(substr($photo['src'], 8));
        $this->get('/en/media-centre')->assertOk()->assertSeeText('Community exhibition')->assertDontSee('Unreleased photo');
        Livewire::test(GalleryEditor::class)->fillForm(['items' => [['title' => 'Commission film', 'type' => 'video', 'external_url' => 'https://www.youtube.com/watch?v=sample', 'published' => true]]])->call('save')->assertHasNoFormErrors();
        Livewire::test(GalleryEditor::class)->call('save')->assertHasNoFormErrors();
        $this->get('/en/media-centre')->assertOk()->assertSee('https://www.youtube.com/watch?v=sample');
    }

    public function test_page_content_can_be_edited_independently_in_each_language(): void
    {
        $key = 'values.'.sha1('about.lead');
        Livewire::test(PageContentEditor::class)->fillForm([$key => 'A commission serving our communities.'])->call('save')->assertHasNoFormErrors();
        $this->assertSame('A commission serving our communities.', Site::content('en')['about']['lead']);
        $this->get('/en/about')->assertOk()->assertSee('A commission serving our communities.');
        Livewire::test(PageContentEditor::class, ['locale' => 'fr'])->fillForm([$key => 'Une commission au service de nos communautés.'])->call('save')->assertHasNoFormErrors();
        $this->get('/fr/about')->assertOk()->assertSee('Une commission au service de nos communautés.');
        $this->assertSame('A commission serving our communities.', Site::content('en')['about']['lead']);
    }

    public function test_image_replacement_can_be_restored_and_uploads_join_the_library(): void
    {
        Storage::fake('public');
        $path = 'images/great-zim-view.jpg';
        Livewire::test(ImageLibrary::class)->set('uploads.'.sha1($path), UploadedFile::fake()->image('replacement.jpg'))->call('replace', $path)->assertHasNoErrors();
        $replacement = Site::imageOverrides()[$path];
        Storage::disk('public')->assertExists(substr($replacement, 8));
        $this->get('/en')->assertOk()->assertSee($replacement);
        Livewire::test(ImageLibrary::class)->call('restore', $path)->assertHasNoErrors();
        $this->assertArrayNotHasKey($path, Site::imageOverrides());
        Livewire::test(ImageLibrary::class)->set('newImage', UploadedFile::fake()->image('library.jpg'))->call('upload')->assertHasNoErrors();
        $this->assertTrue(collect(Site::imageInventory())->contains(fn ($file) => str_starts_with($file, 'storage/site/library/')));
        Livewire::test(ImageLibrary::class)->call('replace', '../.env')->assertStatus(404);
    }

    public function test_homepage_shows_published_news_and_excludes_drafts_and_future_stories(): void
    {
        foreach ([['Published community story', 'published', now()->subDay()], ['Private draft story', 'draft', now()->subDay()], ['Scheduled future story', 'published', now()->addDay()]] as [$title, $status, $date]) {
            Article::create(['title' => ['en' => $title], 'status' => $status, 'published_at' => $date, 'category' => 'news']);
        }
        $this->get('/en')->assertOk()->assertSee('Published community story')->assertDontSee('Private draft story')->assertDontSee('Scheduled future story');
    }

    public function test_advertisements_publish_only_during_their_schedule(): void
    {
        Livewire::test(CreateAdvertisement::class)->fillForm([
            'title_en' => 'Heritage conference registration', 'target_url' => 'https://example.org/register', 'placement' => 'homepage', 'is_active' => true,
            'starts_at' => now()->subDay()->toDateTimeString(), 'ends_at' => now()->addDay()->toDateTimeString(),
        ])->call('create')->assertHasNoFormErrors();
        $ad = Advertisement::sole();
        $this->get('/en')->assertOk()->assertSee('Heritage conference registration')->assertSee('https://example.org/register');
        $ad->update(['ends_at' => now()->subHour()]);
        $this->get('/en')->assertOk()->assertDontSee('Heritage conference registration');
        $ad->update(['placement' => 'site_footer', 'ends_at' => now()->addDay()]);
        $this->get('/en/about')->assertOk()->assertSee('Heritage conference registration');
        $ad->update(['is_active' => false]);
        $this->get('/en/about')->assertOk()->assertDontSee('Heritage conference registration');
        Livewire::test(CreateAdvertisement::class)->fillForm(['title_en' => 'Bad link', 'target_url' => 'javascript:alert(1)'])->call('create')->assertHasFormErrors(['target_url']);
    }
}
