<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\ArticleResource;
use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ArticleResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_article_resource_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(ArticleResource::getUrl('index'))
            ->assertSuccessful();
    }

    public function test_can_render_article_resource_create()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(ArticleResource::getUrl('create'))
            ->assertSuccessful();
    }

    public function test_can_create_article()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        Livewire::actingAs($admin)
            ->test(ArticleResource\Pages\CreateArticle::class)
            ->fillForm([
                'title_en' => 'Test Article',
                'category' => 'news', // added missing field
                'status' => 'published',
                'published_at' => now()->toDateString(),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('articles', [
            'status' => 'published',
        ]);
    }
}
