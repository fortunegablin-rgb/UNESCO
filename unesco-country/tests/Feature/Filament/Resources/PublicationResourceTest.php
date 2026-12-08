<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\PublicationResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PublicationResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_publication_resource_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(PublicationResource::getUrl('index'))
            ->assertSuccessful();
    }
}
