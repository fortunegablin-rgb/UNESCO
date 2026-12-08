<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\PageResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PageResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_page_resource_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(PageResource::getUrl('index'))
            ->assertSuccessful();
    }

    public function test_can_render_page_resource_create()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(PageResource::getUrl('create'))
            ->assertSuccessful();
    }
}
