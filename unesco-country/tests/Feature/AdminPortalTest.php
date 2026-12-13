<?php

namespace Tests\Feature;

use App\Filament\Auth\CustomLogin;
use App\Filament\Resources\ArticleResource\Pages\CreateArticle;
use App\Filament\Resources\ArticleResource\Pages\EditArticle;
use App\Filament\Resources\EventResource\Pages\CreateEvent;
use App\Filament\Resources\PublicationResource\Pages\CreatePublication;
use App\Filament\Resources\SettingResource\Pages\CreateSetting;
use App\Models\Article;
use App\Models\Publication;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_every_admin_list_and_create_page_renders_and_rejects_non_admins(): void
    {
        $urls = ['/admin', '/admin/site-content-manager'];
        foreach (['articles', 'events', 'publications', 'programmes', 'pages', 'countries', 'designations', 'tags', 'team-members', 'settings'] as $resource) {
            $urls[] = '/admin/'.$resource;
            $urls[] = '/admin/'.$resource.'/create';
        }
        foreach ($urls as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
        $this->actingAs(User::factory()->create(['is_admin' => false]));
        foreach ($urls as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_login_accepts_admins_and_rejects_regular_users_and_wrong_passwords(): void
    {
        foreach ([false, true] as $isAdmin) {
            $user = User::factory()->create(['is_admin' => $isAdmin, 'password' => 'test-password-123']);
            $login = Livewire::test(CustomLogin::class)->fillForm(['email' => $user->email, 'password' => 'wrong-password'])->call('authenticate');
            $login->assertHasErrors('data.email');
            $login = Livewire::test(CustomLogin::class)->fillForm(['email' => $user->email, 'password' => 'test-password-123'])->call('authenticate');
            if ($isAdmin) {
                $login->assertHasNoErrors()->assertRedirect('/admin');
                $this->assertAuthenticatedAs($user);
            } else {
                $login->assertHasErrors('data.email');
                $this->assertGuest();
            }
        }
    }

    public function test_article_can_be_created_edited_and_deleted_with_both_languages(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(CreateArticle::class)->fillForm([
            'title_en' => 'Education for everyone', 'title_fr' => 'Éducation pour tous',
            'excerpt_en' => 'An introduction', 'excerpt_fr' => 'Une introduction',
            'status' => 'published', 'published_at' => today()->toDateString(),
            'category' => 'news', 'sdg_alignment' => ['4', '13'],
        ])->call('create')->assertHasNoFormErrors();
        $article = Article::sole();
        $this->assertSame('Éducation pour tous', $article->getTranslation('title', 'fr'));
        $this->assertSame(['4', '13'], $article->sdg_alignment);
        $this->get('/en/news/'.$article->slug)->assertOk()->assertSee('Education for everyone');
        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->assertFormSet(['title_en' => 'Education for everyone', 'title_fr' => 'Éducation pour tous'])
            ->fillForm(['title_en' => 'Updated education story'])
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame('Updated education story', $article->fresh()->getTranslation('title', 'en'));
        $this->assertSame('Éducation pour tous', $article->fresh()->getTranslation('title', 'fr'));
        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])->callAction('delete');
        $this->assertSoftDeleted($article);
        $this->get('/en/news/'.$article->slug)->assertNotFound();
    }

    public function test_event_date_and_registration_link_are_validated(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(CreateEvent::class)->fillForm([
            'title_en' => 'Education workshop', 'event_date' => '2026-12-10',
            'event_end_date' => '2026-12-09', 'status' => 'upcoming',
            'event_type' => 'workshop', 'registration_url' => 'not-a-url',
        ])->call('create')->assertHasFormErrors(['event_end_date', 'registration_url']);
    }

    public function test_settings_can_be_created(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(CreateSetting::class)->fillForm(['key' => 'contact_email', 'group' => 'contact', 'value' => 'info@example.org'])
            ->call('create')->assertHasNoFormErrors();
        $this->assertDatabaseHas('settings', ['key' => 'contact_email', 'value' => 'info@example.org']);
    }

    public function test_remaining_resources_can_be_created_and_edited(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $cases = [
            ['Country', 'Countries', ['name_en' => 'Zimbabwe', 'name_fr' => 'Zimbabwe', 'code' => 'ZW'], 'name_en', 'Updated Zimbabwe'],
            ['Event', 'Events', ['title_en' => 'Workshop', 'event_date' => '2026-12-10', 'event_type' => 'workshop', 'status' => 'upcoming'], 'title_en', 'Updated workshop'],
            ['Programme', 'Programmes', ['title_en' => 'Education', 'status' => 'active'], 'title_en', 'Updated education'],
            ['Publication', 'Publications', ['title_en' => 'Annual report', 'category' => 'report'], 'title_en', 'Updated report'],
            ['Page', 'Pages', ['title_en' => 'New page', 'status' => 'draft', 'template' => 'default'], 'title_en', 'Updated page'],
            ['TeamMember', 'TeamMembers', ['name' => 'Website editor', 'title_en' => 'Editor', 'title_fr' => 'Rédacteur'], 'name', 'Senior editor'],
            ['Tag', 'Tags', ['name' => 'Education'], 'name', 'Learning'],
            ['Designation', 'Designations', ['name' => 'Great Zimbabwe', 'country_id' => 1, 'type' => 'world_heritage'], 'name', 'Great Zimbabwe National Monument'],
        ];
        foreach ($cases as [$name, $plural, $fields, $field, $updated]) {
            $create = "App\\Filament\\Resources\\{$name}Resource\\Pages\\Create{$name}";
            $edit = "App\\Filament\\Resources\\{$name}Resource\\Pages\\Edit{$name}";
            $model = "App\\Models\\{$name}";
            Livewire::test($create)->fillForm($fields)->call('create')->assertHasNoFormErrors();
            $record = $model::sole();
            Livewire::test($edit, ['record' => $record->getRouteKey()])
                ->assertFormSet([$field => $fields[$field]])->fillForm([$field => $updated])->call('save')->assertHasNoFormErrors();
            Livewire::test($edit, ['record' => $record->getRouteKey()])->assertFormSet([$field => $updated]);
        }
    }

    public function test_article_featured_image_and_publication_uploads_are_saved_publicly(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(CreateArticle::class)->fillForm([
            'title_en' => 'Story with a photo', 'category' => 'news', 'status' => 'draft',
            'featured_image' => UploadedFile::fake()->image('story.jpg'),
        ])->call('create')->assertHasNoFormErrors();
        $article = Article::sole();
        $this->assertNotNull($article->featured_image);
        Storage::disk('public')->assertExists($article->featured_image);

        Livewire::test(CreatePublication::class)->fillForm([
            'title_en' => 'Report with downloads', 'category' => 'report',
            'cover_image' => UploadedFile::fake()->image('cover.jpg'),
            'file_path' => UploadedFile::fake()->create('report.pdf', 20, 'application/pdf'),
        ])->call('create')->assertHasNoFormErrors();
        $publication = Publication::sole();
        Storage::disk('public')->assertExists([$publication->cover_image, $publication->file_path]);
        $this->get('/en/publications/'.$publication->slug)->assertOk()->assertSee('storage/'.$publication->file_path);
    }

    public function test_duplicate_article_titles_receive_distinct_slugs(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        for ($i = 0; $i < 2; $i++) {
            Livewire::test(CreateArticle::class)->fillForm([
                'title_en' => 'Education update', 'category' => 'news', 'status' => 'draft',
            ])->call('create')->assertHasNoFormErrors();
        }
        $this->assertSame(['education-update', 'education-update-2'], Article::orderBy('id')->pluck('slug')->all());
    }

    public function test_admin_can_sign_in_with_a_username(): void
    {
        $admin = User::factory()->create(['username' => 'admin', 'password' => 'test-password-123', 'is_admin' => true]);
        Livewire::test(CustomLogin::class)->fillForm(['email' => 'admin', 'password' => 'test-password-123'])
            ->call('authenticate')->assertHasNoErrors()->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }
}
