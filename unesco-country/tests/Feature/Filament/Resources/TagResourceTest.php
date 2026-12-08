<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\TagResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TagResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_tag_resource_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(TagResource::getUrl('index'))
            ->assertSuccessful();
    }
}
