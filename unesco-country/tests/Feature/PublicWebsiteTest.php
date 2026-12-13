<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Support\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_configured_public_pages_render_in_both_languages(): void
    {
        $paths = ['', '/about', '/about/secretary-general', '/about/governance', '/programmes', '/unesco-in-zimbabwe', '/unesco-in-zimbabwe/conventions', '/opportunities', '/media-centre', '/partnerships', '/news', '/events', '/publications', '/notices', '/contact', '/search?q=education'];
        foreach (Site::sectors() as $slug => $sector) {
            $paths[] = '/programmes/'.$slug;
            foreach ($sector['programmes'] as $key => $programme) {
                $paths[] = '/programmes/'.$slug.'/'.$key;
            }
        }
        foreach (Site::collections() as $slug => $collection) {
            if (empty($collection['items'])) {
                continue;
            }
            $paths[] = '/unesco-in-zimbabwe/'.$slug;
            foreach ($collection['items'] as $key => $item) {
                $paths[] = '/unesco-in-zimbabwe/'.$slug.'/'.$key;
            }
        }
        foreach (['en', 'fr'] as $locale) {
            foreach ($paths as $path) {
                $this->get('/'.$locale.$path)->assertOk()->assertSee('lang="'.$locale.'"', false);
            }
        }
    }

    public function test_invalid_search_values_are_rejected_without_a_server_error(): void
    {
        $this->getJson('/en/search?q[]=education')->assertUnprocessable()->assertJsonValidationErrors('q');
        $this->getJson('/en/publications?search[]=education')->assertUnprocessable()->assertJsonValidationErrors('search');
        $this->getJson('/en/search?q='.str_repeat('a', 201))->assertUnprocessable();
    }

    public function test_events_today_and_ongoing_events_are_not_archived(): void
    {
        $this->travelTo(now()->startOfDay()->addHours(12));
        Event::create(['title' => ['en' => 'Today workshop'], 'event_date' => today(), 'event_type' => 'workshop', 'status' => 'ongoing']);
        Event::create(['title' => ['en' => 'Multi day conference'], 'event_date' => today()->subDays(2), 'event_end_date' => today()->addDay(), 'event_type' => 'conference', 'status' => 'ongoing']);
        $this->get('/en/events')->assertOk()->assertSee('Current and upcoming events')->assertSee('Today workshop')->assertSee('Multi day conference')->assertDontSee('Past events');
    }

    public function test_contact_form_validates_and_stores_an_enquiry(): void
    {
        $this->from('/en/contact')->post('/en/contact', [])->assertSessionHasErrors(['name', 'email', 'enquiry_area', 'subject', 'message', 'consent']);
        $this->post('/en/contact', [
            'name' => 'Website test', 'email' => 'website-test@example.test', 'enquiry_area' => 'general',
            'subject' => 'Test enquiry', 'message' => 'This is a test of the website contact form.', 'consent' => '1',
        ])->assertRedirect('/en/contact')->assertSessionHas('contact_status');
        $this->assertDatabaseHas('contact_messages', ['email' => 'website-test@example.test', 'locale' => 'en']);
    }

    public function test_unknown_content_returns_not_found(): void
    {
        foreach (['/de', '/en/programmes/missing', '/en/programmes/education/missing', '/en/unesco-in-zimbabwe/missing', '/en/news/missing', '/en/events/missing', '/en/publications/missing'] as $url) {
            $this->get($url)->assertNotFound();
        }
    }
}
