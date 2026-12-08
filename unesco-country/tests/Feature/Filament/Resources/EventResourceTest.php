<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\EventResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EventResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_event_resource_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(EventResource::getUrl('index'))
            ->assertSuccessful();
    }
}
