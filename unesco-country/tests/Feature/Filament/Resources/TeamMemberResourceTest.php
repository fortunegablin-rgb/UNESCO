<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\TeamMemberResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TeamMemberResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_team_member_resource_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(TeamMemberResource::getUrl('index'))
            ->assertSuccessful();
    }
}
