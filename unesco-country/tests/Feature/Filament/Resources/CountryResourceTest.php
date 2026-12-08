<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\CountryResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CountryResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_country_resource_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(CountryResource::getUrl('index'))
            ->assertSuccessful();
    }
}
