<?php

namespace Tests\Feature;

use App\Filament\Pages\SiteContentManager;
use App\Models\User;
use App\Support\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;
use Tests\TestCase;

class SiteContentAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_site_content_and_chatbot_settings(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        Livewire::actingAs($admin)
            ->test(SiteContentManager::class)
            ->set('data.hero.banner', 'Learning')
            ->set('data.chatbot_enabled', true)
            ->set('data.areas.education.intro', "A clear introduction.\n\nA second paragraph.")
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Learning', data_get(Site::content(), 'home.hero.banner'));
        $this->assertTrue((bool) data_get(Site::content(), 'chatbot.enabled'));
        $this->assertSame(['A clear introduction.', 'A second paragraph.'], Site::sector('education')['intro']);
        $this->postJson('/en/chatbot/ask', ['question' => 'education programme'])->assertOk();
    }

    public function test_admin_can_replace_a_website_picture_immediately(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $upload = UploadedFile::fake()->image('new-heritage.jpg');

        $component = Livewire::actingAs($admin)
            ->test(SiteContentManager::class)
            ->assertSee('Homepage — banner, services and featured images')
            ->assertSee('Great Zim View')
            ->assertSee('Science Partnership')
            ->assertSee('Programmes — area pages')
            ->set('imageUploads.2', $upload)
            ->call('replaceImage', 2)
            ->assertHasNoErrors()
            ->assertSee('A replacement picture is in use.');

        $replacement = Site::imageOverrides()['images/great-zim-view.jpg'] ?? null;
        $this->assertNotNull($replacement);
        $this->assertStringStartsWith('images/site-uploads/', $replacement);
        $this->assertTrue(File::exists(public_path($replacement)));
        $this->assertStringContainsString('images/site-uploads/', Site::image('images/great-zim-view.jpg'));

        $component->call('clearImageOverride', 2)->assertHasNoErrors();
        $this->assertArrayNotHasKey('images/great-zim-view.jpg', Site::imageOverrides());
        $this->assertStringEndsWith('/images/great-zim-view.jpg', Site::image('images/great-zim-view.jpg'));

        File::delete(public_path($replacement));
    }

    public function test_website_content_manager_is_restricted_to_admins(): void
    {
        $this->get('/admin/site-content-manager')->assertRedirect('/admin/login');

        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->get('/admin/site-content-manager')
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get('/admin/site-content-manager')
            ->assertOk()
            ->assertSee('Website content manager')
            ->assertSee('Replace website pictures');
    }

    public function test_uploaded_gallery_picture_survives_a_second_save(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $paths = [];
        try {
            $component = Livewire::actingAs($admin)->test(SiteContentManager::class)
                ->set('galleryPhotoUploads', [UploadedFile::fake()->image('gallery.jpg')])
                ->call('save')->assertHasNoErrors();
            $photos = Site::content()['media']['gallery_photos'];
            $uploaded = collect($photos)->first(fn ($photo) => str_starts_with($photo['src'], 'images/gallery/photo-'));
            $this->assertNotNull($uploaded);
            $paths[] = public_path($uploaded['src']);
            $component->call('save')->assertHasNoErrors();
            $this->assertSame($photos, Site::content()['media']['gallery_photos']);
        } finally {
            File::delete($paths);
        }
    }

    public function test_replacing_one_picture_does_not_save_another_pending_upload(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $path = null;
        try {
            Livewire::actingAs($admin)->test(SiteContentManager::class)
                ->set('imageUploads.2', UploadedFile::fake()->image('heritage.jpg'))
                ->set('imageUploads.3', UploadedFile::fake()->create('invalid.txt', 1))
                ->call('replaceImage', 2)->assertHasNoErrors();
            $overrides = Site::imageOverrides();
            $this->assertCount(1, $overrides);
            $path = public_path(reset($overrides));
            $this->assertFileExists($path);
        } finally {
            if ($path) {
                File::delete($path);
            }
        }
    }

    public function test_removing_a_leader_keeps_pending_portraits_with_their_person(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $component = Livewire::actingAs($admin)->test(SiteContentManager::class)
            ->set('data.leadership', [
                ['name' => 'First leader', 'role' => 'Chairperson'],
                ['name' => 'Second leader', 'role' => 'Secretary'],
            ])
            ->set('leadershipPhotoUploads.1', UploadedFile::fake()->image('second.jpg'))
            ->call('removeRow', 'leadership', 0)->assertHasNoErrors();
        $this->assertSame('Second leader', $component->get('data.leadership.0.name'));
        $this->assertSame('second.jpg', $component->get('leadershipPhotoUploads.0')->getClientOriginalName());
    }
}
