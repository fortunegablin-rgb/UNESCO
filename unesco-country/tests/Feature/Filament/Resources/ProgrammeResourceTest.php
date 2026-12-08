<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\ProgrammeResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProgrammeResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_programme_resource_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(ProgrammeResource::getUrl('index'))
            ->assertSuccessful();
    }
}
