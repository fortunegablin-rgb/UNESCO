<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Support\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_chatbot_endpoint_is_disabled_by_default(): void
    {
        $this->postJson('/en/chatbot/ask', ['question' => 'education'])->assertNotFound();
    }

    public function test_chatbot_returns_only_relevant_site_content_and_links(): void
    {
        Site::saveContentOverrides(['chatbot' => ['enabled' => true]]);

        $this->postJson('/en/chatbot/ask', ['question' => 'education programme'])
            ->assertOk()
            ->assertJsonStructure(['result' => ['answer', 'sources' => [['title', 'excerpt', 'url']]]])
            ->assertJsonFragment(['title' => 'Education']);

        $this->postJson('/en/chatbot/ask', ['question' => 'what is the weather on Mars'])
            ->assertOk()
            ->assertExactJson(['result' => null]);

        Setting::query()->where('key', 'site_content_overrides')->delete();
        cache()->forget('site.content.overrides');
    }

    public function test_chatbot_validation_returns_json_for_invalid_questions(): void
    {
        Site::saveContentOverrides(['chatbot' => ['enabled' => true]]);
        $this->postJson('/en/chatbot/ask', ['question' => 'a'])
            ->assertUnprocessable()->assertJsonValidationErrors('question');
    }
}
