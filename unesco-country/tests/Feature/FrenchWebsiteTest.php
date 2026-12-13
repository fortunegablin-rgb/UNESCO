<?php

namespace Tests\Feature;

use App\Filament\Pages\SiteContentManager;
use App\Models\User;
use App\Support\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Lang;
use Livewire\Livewire;
use Tests\TestCase;

class FrenchWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_french_pages_translate_institutional_content_and_forms(): void
    {
        $this->get('/fr')->assertOk()->assertSee('Patrimoine')->assertSee('Relier le Zimbabwe à l’UNESCO')->assertDontSee('La version française de ce site est en préparation.')->assertDontSee('Events Calendar')->assertDontSee('All notices');
        $this->get('/fr/programmes/education/aspnet')->assertOk()->assertSee('Réseau des écoles associées de l’UNESCO')->assertSee('Promouvoir les valeurs et principes de l’UNESCO')->assertDontSee('Who Can Participate?');
        $this->get('/fr/contact')->assertOk()->assertSee('Nom complet')->assertSee('Envoyer la demande')->assertDontSee('Submit enquiry');
        $this->postJson('/fr/contact', [])->assertUnprocessable()->assertJsonFragment(['Le champ nom complet est obligatoire.']);
        $this->get('/fr/search?q=education')->assertOk()->assertSee('Éducation')->assertSee('résultat');
    }

    public function test_localized_content_preserves_route_identifiers_and_media_paths(): void
    {
        $en = Site::content('en');
        $fr = Site::content('fr');
        $this->assertSame($en['home']['featured']['items'][1]['route'], $fr['home']['featured']['items'][1]['route']);
        $this->assertSame($en['sectors']['education']['slug'], $fr['sectors']['education']['slug']);
        $this->assertSame($en['sectors']['education']['image'], $fr['sectors']['education']['image']);
        $this->assertNotSame($en['about']['body'], $fr['about']['body']);
    }

    public function test_every_institutional_display_string_has_a_french_catalogue_entry(): void
    {
        $walk = function (array $content) use (&$walk): void {
            foreach ($content as $key => $value) {
                if (in_array($key, ['route', 'params', 'index_params', 'slug', 'icon', 'image', 'photo', 'src', 'poster', 'href', 'path', 'focus', 'index_route'], true)) {
                    continue;
                }
                if (is_array($value)) {
                    $walk($value);

                    continue;
                }
                if (! is_string($value) || ! preg_match('/[A-Z]/', $value) || preg_match('~^(images/|videos/|https?://|#)~', $value)) {
                    continue;
                }
                $this->assertTrue(Lang::hasForLocale($value, 'fr'), 'Missing French translation: '.$value);
            }
        };
        $walk(config('zimnatcom'));
    }

    public function test_editor_can_save_french_content_without_overwriting_english(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $english = Site::content('en')['home']['hero']['title'];
        Livewire::test(SiteContentManager::class)->set('locale', 'fr')
            ->set('data.hero.title', 'Un titre français personnalisé')->call('save')->assertHasNoErrors();
        $this->assertSame('Un titre français personnalisé', Site::content('fr')['home']['hero']['title']);
        $this->assertSame($english, Site::content('en')['home']['hero']['title']);
        $this->get('/fr')->assertSee('Un titre français personnalisé');
        $this->get('/en')->assertDontSee('Un titre français personnalisé');
    }

    public function test_chatbot_returns_french_sources_for_french_questions(): void
    {
        Site::saveContentOverrides(['chatbot' => ['enabled' => true]]);
        $this->postJson('/fr/chatbot/ask', ['question' => 'éducation'])->assertOk()
            ->assertJsonFragment(['title' => 'Éducation'])
            ->assertJsonPath('result.sources.0.url', url('/fr/programmes/education'));
    }
}
