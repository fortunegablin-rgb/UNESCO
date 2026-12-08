<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\DesignationResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DesignationResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_designation_resource_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(DesignationResource::getUrl('index'))
            ->assertSuccessful();
    }
}
